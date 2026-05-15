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
        try {
            $response = Http::withoutVerifying()->get($this->baseUrl . $endpoint, $params);
            if ($response->successful()) {
                $body = $response->json();
                if (($body['respon'] ?? '') === 'true' && isset($body['data'])) {
                    return $body['data'];
                }
            }
        } catch (\Exception $e) { }
        return [];
    }

    protected function mapUserDetailData(array $data): array
    {
        return array_filter(['nama_lengkap' => $data['nama'] ?? null, 'aktif' => true], fn($v) => !is_null($v));
    }

    protected function mapDosenData(array $data, string $userDetailId): array
    {
        $fak = $data['fakultas'] ?? $data['fakutlas'] ?? null;
        return array_filter([
            'user_detail_id' => $userDetailId,
            'nidn' => $data['nidn'] ?? null,
            'fakultas_id' => $fak ? $this->lookupFakultas($fak) : null,
            'prodi_id' => !empty($data['prodi']) ? $this->lookupProdi($data['prodi']) : null,
        ], fn($v) => !is_null($v));
    }

    protected function mapPegawaiData(array $data, string $userDetailId): array
    {
        return array_filter([
            'user_detail_id'      => $userDetailId,
            'nip'                 => $data['nip'] ?? null,
            'unit_kerja'          => $data['unit_kerja'] ?? null,
            'divisi'              => $data['divisi'] ?? $data['devisi'] ?? null,
            'jabatan_struktural'  => $data['jabatan_struktural'] ?? null,
            'jabatan_fungsional'  => $data['jabatan_fungsional'] ?? null,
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

    protected function lookupFakultas(string $name): ?string
    {
        return Fakultas::where('nama', 'like', '%' . $name . '%')->first()?->id;
    }

    protected function lookupProdi(string $name): ?string
    {
        return Prodi::where('nama', 'like', '%' . $name . '%')->first()?->id;
    }

    public function syncMahasiswaFromApiList(?string $angkatan = null, ?callable $onProgress = null): array
    {
        $page = 1; $report = ['total_pages' => 0, 'total_imported' => 0, 'total_failed' => 0];
        do {
            try {
                $params = ['page' => $page]; if ($angkatan) $params['angkatan'] = $angkatan;
                $response = Http::withoutVerifying()->get($this->baseUrl . 'listmahasiswa', $params);
                if (!$response->successful()) break;
                $list = $response->json()['data'] ?? [];
                if (empty($list)) break;
                foreach ($list as $item) {
                    if ($nim = $item['nim'] ?? null) {
                        if ($user = User::where('username', $nim)->first()) {
                            $res = $this->syncUserDetail($user);
                            if ($res['success']) $report['total_imported']++; else $report['total_failed']++;
                        }
                    }
                }
                $report['total_pages']++; if ($onProgress) $onProgress($page, count($list));
                $page++;
            } catch (\Exception $e) { break; }
        } while (count($list ?? []) >= 10);
        return $report;
    }
}
