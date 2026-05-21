<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Services\SainsApiService;
use Spatie\Permission\Models\Role;
use Spatie\Activitylog\Models\Activity;

class Login extends Component
{
    public $username = '';
    public $password = '';
    public $remember = false;

    protected $rules = [
        'username' => 'required',
        'password' => 'required',
    ];

    public function authenticate()
    {
        $this->validate();

        try {
            // ─────────────────────────────────────────────────────────────────
            // JALUR 1: User sudah ada di DB lokal
            // ─────────────────────────────────────────────────────────────────
            $localUser = User::where('username', $this->username)->first();

            if ($localUser && Auth::attempt(
                ['username' => $this->username, 'password' => $this->password],
                $this->remember
            )) {
                if ($localUser->roles()->count() === 0) {
                    Auth::logout();
                    
                    // Log failed login - no role
                    activity()
                        ->causedBy($localUser)
                        ->withProperties([
                            'ip' => request()->ip(),
                            'user_agent' => request()->userAgent(),
                            'success' => false,
                            'reason' => 'No role assigned'
                        ])
                        ->log('login attempt failed');
                    
                    session()->flash('error', 'Akun Anda tidak memiliki hak akses (Role) yang terdaftar di Sistem HR.');
                    return;
                }

                // FIX BUG #1: Tetap sync nama dari API meski login lokal berhasil,
                // agar nama yang tersimpan di DB selalu up-to-date dari Sains API.
                $this->syncNamaFromApi($localUser, app(SainsApiService::class));

                // Log successful login
                activity()
                    ->causedBy($localUser)
                    ->withProperties([
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'success' => true,
                        'method' => 'local'
                    ])
                    ->log('login successful');

                return redirect()->intended(route('dashboard'));
            }

            // ─────────────────────────────────────────────────────────────────
            // JALUR 2: Fallback — autentikasi lewat API Sains
            // ─────────────────────────────────────────────────────────────────
            $loginResponse = Http::withoutVerifying()->post(
                'http://sains.universitaspahlawan.ac.id/api/login',
                [
                    'username' => $this->username,
                    'password' => $this->password,
                ]
            );

            // dd($loginResponse);


            if (!$loginResponse->successful()) {
                // Log failed login - API error
                activity()
                    ->withProperties([
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'success' => false,
                        'username' => $this->username,
                        'reason' => 'Invalid credentials or API error'
                    ])
                    ->log('login attempt failed');
                
                session()->flash('error', 'Kredensial tidak cocok dengan data kami atau API Universitas Pahlawan.');
                return;
            }

            $loginData = $loginResponse->json();

            // Log untuk debug login dosen
            Log::info("Login API Response for {$this->username}:", ['data' => $loginData]);

            if (!isset($loginData['isSuccess']) || $loginData['isSuccess'] != 200 || !isset($loginData['username'])) {
                // Log failed login - invalid response
                activity()
                    ->withProperties([
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'success' => false,
                        'username' => $this->username,
                        'reason' => 'Invalid API response'
                    ])
                    ->log('login attempt failed');
                
                session()->flash('error', 'Kredensial tidak cocok dengan data kami atau API Universitas Pahlawan.');
                return;
            }

            $username  = $loginData['username'];
            $apiRole   = isset($loginData['role']) ? strtolower($loginData['role']) : null;
            $token     = $loginData['token'] ?? null;

            $sainsApiService = app(SainsApiService::class);

            // Jika API Login tidak memberikan role, kita paksa discovery untuk mencari role yang tepat
            // Ini biasanya terjadi pada akun Dosen atau akun tertentu di API Sains
            $roleDetailData = $sainsApiService->fetchDetailWithDiscovery($username, $apiRole, $token);
            
            // Update apiRole jika ditemukan role yang berbeda melalui discovery
            if ($roleDetailData && isset($roleDetailData['_discovered_role'])) {
                $apiRole = $roleDetailData['_discovered_role'];
            }

            // dd($roleDetailData);

            // FIX BUG #2: Pastikan nama diambil dari key 'nama' hasil API detail.
            // Fallback bertingkat: nama dari API detail → nama dari response login → username
            $fullName = $username; // Default awal
            if (!empty($roleDetailData['nama'])) {
                $fullName = $roleDetailData['nama'];
            } elseif (!empty($loginData['name'])) {
                $fullName = $loginData['name'];
            }

            $emailValue = !empty($loginData['email'])
                ? $loginData['email']
                : $username . '@universitaspahlawan.ac.id';

            // FIX BUG #3: Pisahkan find dan update agar nama SELALU diperbarui,
            // tidak bergantung pada perilaku updateOrCreate yang hanya mengisi
            // kolom values saat INSERT pertama kali.
            $user = User::where('username', $username)->first();

            if ($user) {
                // User sudah ada — paksa update nama & data lain
                $user->update([
                    'name'     => $fullName,
                    'email'    => $emailValue,
                    'password' => bcrypt($this->password),
                    'aktif'    => true,
                ]);
            } else {
                // User baru — buat record
                $user = User::create([
                    'username' => $username,
                    'name'     => $fullName,
                    'email'    => $emailValue,
                    'password' => bcrypt($this->password),
                    'aktif'    => true,
                ]);
            }

            // Assign roles secara lokal
            if ($username === '1855201011') {
                Role::firstOrCreate(['name' => 'admin',      'guard_name' => 'web']);
                Role::firstOrCreate(['name' => 'mahasiswa',  'guard_name' => 'web']);
                $user->syncRoles(['admin', 'mahasiswa']);
            } elseif ($username === '101029074') {
                Role::firstOrCreate(['name' => 'admin',      'guard_name' => 'web']);
                Role::firstOrCreate(['name' => 'pegawai',  'guard_name' => 'web']);
                $user->syncRoles(['admin', 'pegawai']);
            } elseif ($username === '096542033') {
                Role::firstOrCreate(['name' => 'pimpinan_hr',      'guard_name' => 'web']);
                Role::firstOrCreate(['name' => 'pegawai',      'guard_name' => 'web']);
                $user->syncRoles(['pimpinan_hr', 'pegawai']);
            } elseif ($apiRole) {
                Role::firstOrCreate(['name' => $apiRole, 'guard_name' => 'web']);
                if (!$user->hasRole($apiRole)) {
                    $user->assignRole($apiRole);
                }
            }

            // Pengecekan Akses Role
            if ($user->roles()->count() === 0) {
                // Log failed login - no role after API auth
                activity()
                    ->causedBy($user)
                    ->withProperties([
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'success' => false,
                        'reason' => 'No role assigned after API authentication'
                    ])
                    ->log('login attempt failed');
                
                session()->flash('error', 'Akun Anda tidak memiliki hak akses (Role) yang terdaftar di Sistem HR.');
                return;
            }

            // Sinkronisasi UserDetail dan Tabel Detail Peran
            try {
                // Simpan token ke session untuk digunakan sinkronisasi manual nantinya
                if (!empty($token)) {
                    session(['sains_api_token' => $token]);
                }
                
                $sainsApiService->syncUserDetail($user, $token);
            } catch (\Exception $e) {
                Log::error("Login: Gagal sinkronisasi UserDetail untuk {$user->username}: " . $e->getMessage());
            }

            Auth::login($user, $this->remember);
            
            // Log successful login via API
            activity()
                ->causedBy($user)
                ->withProperties([
                    'ip' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'success' => true,
                    'method' => 'api'
                ])
                ->log('login successful');
            
            return redirect()->intended(route('dashboard'));
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal terhubung ke API: ' . $e->getMessage());
        }
    }

    /**
     * Sinkronisasi nama user dari API Sains tanpa mengganggu proses login.
     * Dipanggil saat user login lewat jalur lokal agar nama selalu terbaru.
     */
    protected function syncNamaFromApi(User $user, SainsApiService $sainsApiService): void
    {
        try {
            $initialRole = $user->roles
                ->whereIn('name', ['dosen', 'pegawai', 'mahasiswa'])
                ->first()?->name;

            $roleDetailData = $sainsApiService->fetchDetailWithDiscovery($user->username, $initialRole);

            if (!empty($roleDetailData['nama']) && $user->name !== $roleDetailData['nama']) {
                $user->update(['name' => $roleDetailData['nama']]);
                Log::info("Login: Nama user {$user->username} diperbarui menjadi '{$roleDetailData['nama']}'");
            }
        } catch (\Exception $e) {
            // Gagal sync nama tidak boleh menghentikan proses login
            Log::warning("Login: Gagal sync nama untuk {$user->username}: " . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
