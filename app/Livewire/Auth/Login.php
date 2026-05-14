<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Spatie\Permission\Models\Role;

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
            // Coba login secara lokal terlebih dahulu
            $localUser = User::where('username', $this->username)->first();
            if ($localUser && Auth::attempt(['username' => $this->username, 'password' => $this->password], $this->remember)) {
                if ($localUser->roles()->count() === 0) {
                    Auth::logout();
                    session()->flash('error', 'Akun Anda tidak memiliki hak akses (Role) yang terdaftar di Sistem HR.');
                    return;
                }
                return redirect()->intended(route('dashboard'));
            }

            // Jika gagal di lokal, coba sinkronisasi dari API Sains
            $loginResponse = Http::withoutVerifying()->post('https://sains.universitaspahlawan.ac.id/api/login', [
                'username' => $this->username,
                'password' => $this->password,
            ]);

            if ($loginResponse->successful()) {
                $loginData = $loginResponse->json();
                
                // Pastikan response sukses dan mengandung token/username
                if (isset($loginData['isSuccess']) && $loginData['isSuccess'] == 200 && isset($loginData['username'])) {
                    
                    $emailValue = !empty($loginData['email']) ? $loginData['email'] : $loginData['username'] . '@universitaspahlawan.ac.id';
                    
                    // Buat atau update user berdasarkan data dari API
                    $user = User::updateOrCreate(
                        ['username' => $loginData['username']],
                        [
                            'name' => $loginData['name'] ?? $loginData['username'], // Gunakan nama jika ada
                            'email' => $emailValue,
                            'password' => bcrypt($this->password),
                            'aktif' => true
                        ]
                    );

                    // Coba assign role jika diberikan dari API
                    if (isset($loginData['role'])) {
                        $roleName = strtolower($loginData['role']);
                        // Pastikan role exist di database, jika tidak buatkan
                        $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
                        if (!$user->hasRole($roleName)) {
                            $user->assignRole($roleName);
                        }
                    }

                    // Tambahan: Pastikan untuk username 1855201011
                    if ($loginData['username'] === '1855201011') {
                        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
                        Role::firstOrCreate(['name' => 'mahasiswa', 'guard_name' => 'web']);
                        $user->assignRole(['admin', 'mahasiswa']);
                    }

                    // Pengecekan Akses Role
                    if ($user->roles()->count() === 0) {
                        session()->flash('error', 'Akun Anda tidak memiliki hak akses (Role) yang terdaftar di Sistem HR.');
                        return; // Hentikan proses login
                    }

                    Auth::login($user, $this->remember);
                    return redirect()->intended(route('dashboard'));
                }
            }

            session()->flash('error', 'Kredensial tidak cocok dengan data kami atau API Universitas Pahlawan.');

        } catch (\Exception $e) {
            session()->flash('error', 'Gagal terhubung ke API: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
