<?php

namespace App\Services;

use App\Models\Fakultas;
use App\Models\Jabatan;
use App\Models\Prodi;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\DetailDosen;
use App\Models\DetailPegawai;
use App\Models\DetailMahasiswa;
use App\Models\UnitKerja;
use App\Models\StatusKepegawaian;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class SainsApiService
{
    protected string $baseUrl = 'http://sains.universitaspahlawan.ac.id/api/';

    /**
     * Role-to-endpoint mapping yang didukung API Sains.
     */
    protected array $roleEndpoints = [
        'dosen'     => 'dosen',
        'pegawai'   => 'pegawai',
        'mahasiswa' => 'mahasiswa',
    ];

    /**
     * Role fungsional yang tersedia di API Sains.
     * Digunakan untuk discovery otomatis.
     */
    protected array $functionalRoles = ['pegawai', 'dosen', 'mahasiswa'];

    // =========================================================================
    // SECTION 1: AUTENTIKASI
    // =========================================================================

    public function login(string $username, string $password): ?array
    {
        try {
            $response = Http::withoutVerifying()->post($this->baseUrl . 'login', [
                'username' => $username,
                'password' => $password,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['isSuccess']) && $data['isSuccess'] == 200) {
                    return $data;
                }
            }
            return null;
        } catch (\Exception $e) {
            Log::error("SainsApiService::login — Exception: " . $e->getMessage());
            return null;
        }
    }

    // =========================================================================
    // SECTION 2: FETCH DETAIL PENGGUNA
    // =========================================================================

    /**
     * Ambil data detail dari API Sains berdasarkan role tertentu.
     */
    public function fetchDetail(string $username, string $role, ?string $token = null): ?array
    {
        $endpoint = $this->roleEndpoints[$role] ?? null;
        if (!$endpoint) return null;

        try {
            $url = $this->baseUrl . $endpoint;
            
            $request = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept'     => 'application/json',
            ])->withoutVerifying()->timeout(15);

            if ($token) {
                $request->withToken($token);
            }

            $response = $request->get($url, [
                'username' => trim($username)
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                $responRaw = $data['respon'] ?? 'false';
                $isResponTrue = ($responRaw === 'true' || $responRaw === true || $responRaw === 1 || $responRaw === "1");

                if ($isResponTrue && isset($data['data'])) {
                    return $data['data'];
                }
            }
            return null;
        } catch (\Exception $e) {
            Log::error("SainsApiService::fetchDetail — Exception: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Dapatkan token master menggunakan kredensial default jika token user tidak ada.
     */
    public function getMasterToken(): ?string
    {
        if (session()->has('sains_master_token')) {
            return session('sains_master_token');
        }

        $loginData = $this->login('1855201011', '1855201011');
        $token = $loginData['token'] ?? null;

        if ($token) {
            session(['sains_master_token' => $token]);
        }

        return $token;
    }

    /**
     * Ambil data detail dengan discovery otomatis.
     */
    public function fetchDetailWithDiscovery(string $username, ?string $role = null, ?string $token = null): ?array
    {
        // Jika token tidak ada, gunakan token master sebagai fallback
        if (empty($token)) {
            $token = $this->getMasterToken();
            Log::info("SainsApiService: Menggunakan Token Master untuk '{$username}'");
        }

        $rolesToTry = $this->resolveRolesToTry($role);

        foreach ($rolesToTry as $tryRole) {
            $data = $this->fetchDetail($username, $tryRole, $token);
            if ($data) {
                $data['_discovered_role'] = $tryRole;
                return $data;
            }
        }
        return null;
    }

    // =========================================================================
    // SECTION 3: SINKRONISASI PENGGUNA
    // =========================================================================

    public function syncUserDetail(User $user, ?string $token = null): array
    {
        $initialRole = $this->getPrimaryFunctionalRole($user);
        
        // fetchDetailWithDiscovery sudah menangani token fallback
        $apiData = $this->fetchDetailWithDiscovery($user->username, $initialRole, $token);

        if (!$apiData) {
            return ['success' => false, 'message' => "Data API tidak ditemukan di server Sains."];
        }

        $discoveredRole = $apiData['_discovered_role'] ?? $initialRole;

        DB::beginTransaction();
        try {
            $userDetail = $this->upsertUserDetail($user, $apiData);
            $this->updateUserRecord($user, $userDetail, $apiData);
            $this->upsertRoleDetail($discoveredRole, $apiData, $userDetail->id);

            DB::commit();
            return [
                'success' => true, 
                'message' => "Profil berhasil disinkronkan. Terdeteksi sebagai: " . strtoupper($discoveredRole),
                'data' => $apiData
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['success' => false, 'message' => "Kesalahan: " . $e->getMessage()];
        }
    }

    // =========================================================================
    // SECTION 6: PRIVATE HELPERS
    // =========================================================================

    protected function resolveRolesToTry(?string $role): array
    {
        if (!$role || !isset($this->roleEndpoints[$role])) {
            return $this->functionalRoles;
        }
        $others = array_filter($this->functionalRoles, fn($r) => $r !== $role);
        return array_merge([$role], array_values($others));
    }

    protected function getPrimaryFunctionalRole(User $user): ?string
    {
        return $user->roles->whereIn('name', $this->functionalRoles)->first()?->name ?? $user->roles->first()?->name;
    }

    protected function upsertUserDetail(User $user, array $apiData): UserDetail
    {
        $userDetailData = $this->mapUserDetailData($apiData);
        if ($user->user_detail_id) {
            $userDetail = UserDetail::find($user->user_detail_id);
            if ($userDetail) {
                $userDetail->update($userDetailData);
                return $userDetail;
            }
        }
        $emailToMatch = $apiData['email'] ?? $user->email;
        $userDetail = UserDetail::where('email_kampus', $emailToMatch)->orWhere('email', $emailToMatch)->first();
        if ($userDetail) {
            $userDetail->update($userDetailData);
            return $userDetail;
        }
        $userDetailData['email_kampus'] = $emailToMatch;
        return UserDetail::create($userDetailData);
    }

    protected function updateUserRecord(User $user, UserDetail $userDetail, array $apiData): void
    {
        $updates = ['user_detail_id' => $userDetail->id];
        if (!empty($apiData['nama'])) {
            $updates['name'] = $apiData['nama'];
        }
        $user->update($updates);
    }

    protected function upsertRoleDetail(string $role, array $apiData, string $userDetailId): void
    {
        switch ($role) {
            case 'dosen':
                DetailDosen::updateOrCreate(['user_detail_id' => $userDetailId], $this->mapDosenData($apiData, $userDetailId));
                break;
            case 'pegawai':
                DetailPegawai::updateOrCreate(['user_detail_id' => $userDetailId], $this->mapPegawaiData($apiData, $userDetailId));
                break;
            case 'mahasiswa':
                DetailMahasiswa::updateOrCreate(['user_detail_id' => $userDetailId], $this->mapMahasiswaData($apiData, $userDetailId));
                break;
        }
    }

    protected function fetchMasterData(string $endpoint, array $params = []): array
    {
        $token = $this->getMasterToken();
        try {
            $response = Http::withHeaders(['Accept' => 'application/json'])
                ->withoutVerifying()
                ->withToken($token)
                ->timeout(15)
                ->get($this->baseUrl . $endpoint, $params);

            if ($response->successful()) {
                $body = $response->json();
                if (($body['respon'] ?? '') === 'true' && isset($body['data'])) {
                    return $body['data'];
                }
            }
        } catch (\Exception $e) { 
            Log::error("SainsApiService::fetchMasterData Failed ($endpoint): " . $e->getMessage());
        }
        return [];
    }

    protected function mapUserDetailData(array $data): array
    {
        return array_filter(['nama_lengkap' => $data['nama'] ?? null, 'aktif' => true], fn($v) => !is_null($v));
    }

    protected function mapDosenData(array $data, string $userDetailId): array
    {
        $fak = $data['fakultas'] ?? $data['fakutlas'] ?? null;
        $status_pegawai = $data['status_pegawai'] ?? $data['status'] ?? null;
        $unit_kerja = $data['unit_kerja'] ?? $data['fakultas'] ?? null; // Seringkali dosen unit kerjanya adalah fakultas

        return array_filter([
            'user_detail_id' => $userDetailId,
            'nidn' => $data['nidn'] ?? null,
            'fakultas_id' => $fak ? $this->lookupFakultas($fak) : null,
            'prodi_id' => !empty($data['prodi']) ? $this->lookupProdi($data['prodi']) : null,
            'status_kepegawaian_id' => $status_pegawai ? $this->lookupStatusKepegawaian($status_pegawai) : null,
            'unit_kerja_id' => $unit_kerja ? $this->lookupUnitKerja($unit_kerja) : null,
        ], fn($v) => !is_null($v));
    }

    protected function mapPegawaiData(array $data, string $userDetailId): array
    {
        $jabatanStruktural = $data['jabatan_struktural'] ?? null;
        $jabatanFungsional = $data['jabatan_fungsional'] ?? null;
        $unitKerja = $data['unit_kerja'] ?? $data['biro'] ?? $data['lembaga'] ?? null;
        $statusPegawai = $data['status_pegawai'] ?? $data['status'] ?? null;

        // Auto-discovery Jabatan
        if ($jabatanStruktural) $this->lookupJabatan($jabatanStruktural, 'struktural');
        if ($jabatanFungsional) $this->lookupJabatan($jabatanFungsional, 'fungsional');

        return array_filter([
            'user_detail_id'      => $userDetailId,
            'nip'                 => $data['nip'] ?? null,
            'unit_kerja_id'       => $unitKerja ? $this->lookupUnitKerja($unitKerja) : null,
            'status_kepegawaian_id' => $statusPegawai ? $this->lookupStatusKepegawaian($statusPegawai) : null,
            'divisi'              => $data['divisi'] ?? $data['devisi'] ?? null,
            'jabatan_struktural'  => $jabatanStruktural,
            'jabatan_fungsional'  => $jabatanFungsional,
        ], fn($v) => !is_null($v));
    }

    protected function mapMahasiswaData(array $data, string $userDetailId): array
    {
        $fak = $data['fakultas'] ?? $data['fakutlas'] ?? null;
        return array_filter([
            'user_detail_id' => $userDetailId,
            'nim' => $data['nim'] ?? null,
            'semester' => $data['semester'] ?? null,
            'status' => $data['status'] ?? null,
            'sks' => $data['sks'] ?? null,
            'fakultas_id' => $fak ? $this->lookupFakultas($fak) : null,
            'prodi_id' => !empty($data['prodi']) ? $this->lookupProdi($data['prodi']) : null,
        ], fn($v) => !is_null($v));
    }

    protected function lookupFakultas(string $nameOrCode): ?string
    {
        return Fakultas::where('kode', $nameOrCode)
            ->orWhere('nama', 'like', '%' . $nameOrCode . '%')
            ->first()?->id;
    }

    protected function lookupProdi(string $nameOrCode): ?string
    {
        return Prodi::where('kode', $nameOrCode)
            ->orWhere('nama', 'like', '%' . $nameOrCode . '%')
            ->first()?->id;
    }

    protected function lookupJabatan(string $name, string $type): ?string
    {
        $jabatan = Jabatan::updateOrCreate(
            ['nama' => $name],
            ['jenis' => $type, 'aktif' => true]
        );
        return $jabatan->id;
    }

    protected function lookupUnitKerja(string $name): ?string
    {
        $unit = UnitKerja::where('nama', 'like', '%' . $name . '%')
            ->orWhere('singkatan', 'like', '%' . $name . '%')
            ->first();
            
        if (!$unit) {
            // Auto-create if not found to ensure data integrity, though manual categorization later might be needed.
            $unit = UnitKerja::create([
                'nama' => $name,
                'singkatan' => strtoupper(substr($name, 0, 3)),
                'level' => 'biro', // Default level
            ]);
        }
        return $unit->id;
    }

    protected function lookupStatusKepegawaian(string $name): ?string
    {
        $status = StatusKepegawaian::where('nama', 'like', '%' . $name . '%')
            ->orWhere('kode', 'like', '%' . substr($name, 0, 3) . '%')
            ->first();
            
        if (!$status) {
            $status = StatusKepegawaian::create([
                'nama' => $name,
                'kode' => strtoupper(substr($name, 0, 3)),
                'aktif' => true,
            ]);
        }
        return $status->id;
    }

    /**
     * Get preview of totals from API without syncing.
     */
    public function getSyncPreview(): array
    {
        $token = $this->getMasterToken();
        $endpoints = ['listpegawai', 'listdosen'];
        $report = ['pegawai' => 0, 'dosen' => 0, 'total' => 0];

        foreach ($endpoints as $endpoint) {
            try {
                $response = Http::withHeaders(['Accept' => 'application/json'])
                    ->withoutVerifying()->withToken($token)->timeout(15)
                    ->get($this->baseUrl . $endpoint, ['page' => 1]);

                if ($response->successful()) {
                    $body = $response->json();
                    
                    // Specific check for pages.totalCount from User Feedback
                    $count = (int)(
                        $body['pages']['totalCount'] ?? 
                        $body['data']['pages']['totalCount'] ?? 
                        $body['totalCount'] ?? 
                        $body['data']['total'] ?? 
                        $body['total'] ?? 0
                    );
                    
                    $key = str_contains($endpoint, 'pegawai') ? 'pegawai' : 'dosen';
                    $report[$key] = $count;
                    $report['total'] += $count;
                    
                    Log::info("SainsAPI Preview ($endpoint): Total Count Detected = $count");
                } else {
                    Log::error("SainsAPI Preview Failed ($endpoint): " . $response->status());
                }
            } catch (\Exception $e) { 
                Log::error("Preview Sync Exception ($endpoint): " . $e->getMessage()); 
            }
        }
        return $report;
    }

    /**
     * Sinkronisasi data Fakultas secara massal.
     */
    public function syncAllFakultas(): array
    {
        $data = $this->fetchMasterData('fakultas');
        $count = 0;
        foreach ($data as $item) {
            // nm_lemb is the key for faculty name based on debug
            $nama = $item['nm_lemb'] ?? null;
            $kode = $item['id_sms'] ?? null;
            
            if ($nama && $kode) {
                Fakultas::updateOrCreate(
                    ['kode' => $kode],
                    [
                        'nama' => $nama,
                        'aktif' => true
                    ]
                );
                $count++;
            }
        }
        return ['imported' => $count];
    }

    /**
     * Sinkronisasi data Program Studi secara massal.
     */
    public function syncAllProdi(): array
    {
        $data = $this->fetchMasterData('prodi');
        $count = 0;
        foreach ($data as $item) {
            // nm_lemb is the key for prodi name based on debug
            $nama = $item['nm_lemb'] ?? null;
            $kode = $item['id_sms'] ?? null;
            $idFakultasApi = $item['id_induk_sms'] ?? null;

            if ($nama && $kode) {
                $fakultasId = $idFakultasApi ? $this->lookupFakultas($idFakultasApi) : null;

                Prodi::updateOrCreate(
                    ['kode' => $kode],
                    [
                        'nama' => $nama,
                        'fakultas_id' => $fakultasId,
                        'aktif' => true
                    ]
                );
                $count++;
            }
        }
        return ['imported' => $count];
    }

    /**
     * Sinkronisasi data Jabatan secara massal.
     */
    public function syncAllJabatan(): array
    {
        // Standalone Jabatan list endpoint not found, 
        // will use auto-discovery from employee sync.
        return ['imported' => 0, 'message' => 'Gunakan Sinkronisasi Pegawai untuk menemukan Jabatan baru secara otomatis.'];
    }

    /**
     * Sync a specific page of an endpoint.
     */
    public function syncPage(string $endpoint, int $page, string $idKey): array
    {
        $token = $this->getMasterToken();
        $result = ['imported' => 0, 'failed' => 0, 'has_more' => false, 'total_pages' => 0, 'total_count' => 0];

        try {
            $response = Http::withHeaders(['Accept' => 'application/json'])
                ->withoutVerifying()->withToken($token)->timeout(45)
                ->get($this->baseUrl . $endpoint, ['page' => $page]);

            if (!$response->successful()) {
                Log::error("SainsAPI Sync Page $page Failed ($endpoint): " . $response->status());
                return $result;
            }

            $body = $response->json();
            
            // Extract total count and last page from 'pages' object
            $pagesMeta = $body['pages'] ?? $body['data']['pages'] ?? null;
            $totalCount = (int)($pagesMeta['totalCount'] ?? $body['totalCount'] ?? 0);
            
            // Extract the actual list of data
            // Sometimes it's in $body['data'], sometimes $body['data']['data'], or root
            $list = $body['data']['data'] ?? $body['data'] ?? [];
            
            // If the list is empty at 'data', and 'data' was an object containing 'pages', 
            // check if there's a separate key for the list or if it's actually at the root.
            if (isset($body['data']) && !is_array($body['data'])) {
                 // Might be a weird structure, fallback to root if not found
            }

            $lastPage = $pagesMeta['pageCount'] ?? $body['last_page'] ?? ($totalCount > 0 ? ceil($totalCount / 20) : 1);
            
            $result['total_pages'] = (int)$lastPage;
            $result['total_count'] = $totalCount;
            $result['has_more'] = $page < $lastPage;

            foreach ($list as $item) {
                // Skip if item is not an array (metadata)
                if (!is_array($item)) continue;

                $idValue = $item[$idKey] ?? null;
                if ($idValue) {
                    $username = trim($idValue);
                    $user = User::where('username', $username)->first();
                    
                    if (!$user) {
                        $user = User::create([
                            'username' => $username,
                            'name' => $item['nama'] ?? 'User ' . $username,
                            'email' => $username . '@universitaspahlawan.ac.id',
                            'password' => bcrypt($username),
                            'aktif' => true
                        ]);
                        $role = str_contains($endpoint, 'dosen') ? 'dosen' : 'pegawai';
                        $user->assignRole($role);
                    }
                    
                    $res = $this->syncUserDetail($user, $token);
                    if ($res['success']) $result['imported']++; else $result['failed']++;
                }
            }
            
            Log::info("SainsAPI Synced $endpoint Page $page: " . $result['imported'] . " items processed.");

        } catch (\Exception $e) { 
            Log::error("Page Sync Fatal Error ($endpoint Page $page): " . $e->getMessage()); 
        }

        return $result;
    }

    protected function massSync(string $endpoint, string $idKey, ?callable $onProgress = null): array
    {
        $page = 1; 
        $report = ['total_pages' => 0, 'total_imported' => 0, 'total_failed' => 0];
        $token = $this->getMasterToken();
        
        do {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'Accept'     => 'application/json',
                ])
                ->withoutVerifying()
                ->withToken($token)
                ->timeout(30)
                ->get($this->baseUrl . $endpoint, ['page' => $page]);

                if (!$response->successful()) {
                    Log::error("Mass Sync API Request Failed ($endpoint): " . $response->status());
                    break;
                }
                
                $body = $response->json();
                $list = $body['data']['data'] ?? $body['data'] ?? [];
                
                // Detection of API metadata (totalCount, total, last_page)
                $totalData = $body['totalCount'] ?? $body['data']['total'] ?? $body['total'] ?? null;
                $lastPage = $body['last_page'] ?? $body['data']['last_page'] ?? null;

                // If totalData is available but lastPage isn't, assume 10 per page if not specified
                if ($totalData && !$lastPage) {
                    $lastPage = ceil((int)$totalData / 10); 
                }

                if (empty($list)) break;

                foreach ($list as $item) {
                    $idValue = $item[$idKey] ?? null;
                    if ($idValue) {
                        $user = User::where('username', trim($idValue))->first();
                        
                        if (!$user) {
                            $user = User::create([
                                'username' => trim($idValue),
                                'name' => $item['nama'] ?? 'User ' . $idValue,
                                'email' => trim($idValue) . '@universitaspahlawan.ac.id',
                                'password' => bcrypt(trim($idValue)),
                                'aktif' => true
                            ]);
                            
                            if ($endpoint === 'listdosen') $user->assignRole('dosen');
                            else if ($endpoint === 'listpegawai') $user->assignRole('pegawai');
                        }

                        // Use the discovered token for detail sync
                        $res = $this->syncUserDetail($user, $token);
                        if ($res['success']) $report['total_imported']++; else $report['total_failed']++;
                    }
                }
                
                $report['total_pages']++; 
                if ($onProgress) $onProgress($page, count($list), $totalData);
                
                // Stop if we reached the last page
                if ($lastPage && $page >= $lastPage) break;
                
                // Fallback for non-metadata APIs
                if (!$lastPage && count($list) < 5) break; 

                $page++;
            } catch (\Exception $e) { 
                Log::error("Mass Sync Fatal Error ($endpoint): " . $e->getMessage());
                break; 
            }
        } while (true);
        
        return $report;
    }

    public function syncMahasiswaFromApiList(?string $angkatan = null, ?callable $onProgress = null): array
    {
        // Reuse massSync logic if possible, but keep specific parameters for angkatan
        if ($angkatan) {
             $page = 1; $report = ['total_pages' => 0, 'total_imported' => 0, 'total_failed' => 0];
             // ... manual loop for angkatan since massSync is generic
        }
        
        return $this->massSync('listmahasiswa', 'nim', $onProgress);
    }

    /**
     * Sinkronisasi data seluruh Pegawai.
     */
    public function syncAllPegawai(?callable $onProgress = null): array
    {
        return $this->massSync('listpegawai', 'nip', $onProgress);
    }

    /**
     * Sinkronisasi data seluruh Dosen.
     */
    public function syncAllDosen(?callable $onProgress = null): array
    {
        return $this->massSync('listdosen', 'nidn', $onProgress);
    }
}
