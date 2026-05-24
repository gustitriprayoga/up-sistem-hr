<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Fakultas;
use App\Models\Prodi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MasterDataSeeder::class,
            RoleSeeder::class,
            LokasiAbsensiSeeder::class,
            JadwalKerjaSeeder::class,
            ShiftSeeder::class,
            KomponenGajiSeeder::class,
            PengaturanSeeder::class,
            StatusKepegawaianSeeder::class,
            UnitKerjaSeeder::class,
            PegawaiDummySeeder::class,
            PayrollDummySeeder::class,
        ]);

        $this->command->info('Memulai Sinkronisasi Data Master dari API...');

        try {
            // Login ke API
            $loginResponse = Http::withoutVerifying()->post('http://sains.universitaspahlawan.ac.id/api/login', [
                'username' => '1855201011',
                'password' => '1855201011',
            ]);

            if ($loginResponse->failed()) {
                $this->command->error('Gagal login ke API sains.');
                return;
            }

            $loginData = $loginResponse->json();

            // Validasi apakah ada token
            if (!isset($loginData['token'])) {
                $this->command->error('Token tidak ditemukan dari response login.');
                return;
            }

            $token = $loginData['token'];
            $this->command->info('Berhasil Login ke API dan mendapatkan Token.');

            // Fetch Data Fakultas
            $this->command->info('Mengambil data Fakultas...');
            $fakultasResponse = Http::withoutVerifying()->withToken($token)->get('http://sains.universitaspahlawan.ac.id/api/fakultas');

            if ($fakultasResponse->successful() && isset($fakultasResponse->json()['data'])) {
                $fakultasList = $fakultasResponse->json()['data'];
                foreach ($fakultasList as $fakultasData) {
                    Fakultas::updateOrCreate(
                        ['kode' => $fakultasData['id_sms']],
                        [
                            'nama' => $fakultasData['nm_lemb'],
                            'aktif' => true
                        ]
                    );
                }
                $this->command->info('Berhasil sinkronisasi ' . count($fakultasList) . ' Fakultas.');
            } else {
                $this->command->error('Gagal mengambil data Fakultas.');
            }

            // Fetch Data Program Studi
            $this->command->info('Mengambil data Program Studi...');
            $prodiResponse = Http::withoutVerifying()->withToken($token)->get('http://sains.universitaspahlawan.ac.id/api/prodi');

            $mappingJenjang = [
                '86122' => 'S2',
                '46201' => 'S1',
                '61209' => 'S1',
                '60206' => 'S1',
                '13211' => 'S1',
                '74201' => 'S1',
                '14201' => 'S1',
                '15201' => 'S1',
                '13201' => 'S1',
                '94202' => 'S1',
                '88203' => 'S1',
                '86207' => 'S1',
                '86206' => 'S1',
                '85201' => 'S1',
                '84202' => 'S1',
                '61212' => 'S1',
                '54231' => 'S1',
                '26201' => 'S1',
                '55201' => 'S1',
                '22201' => 'S1',
                '15901' => 'Profesi',
                '86906' => 'Profesi',
                '14901' => 'Profesi',
                '15301' => 'D4',
                '15401' => 'D3',
                '14401' => 'D3'
            ];

            if ($prodiResponse->successful() && isset($prodiResponse->json()['data'])) {
                $prodiList = $prodiResponse->json()['data'];
                $suksesProdi = 0;

                foreach ($prodiList as $prodiData) {
                    $kodeProdi = $prodiData['id_sms'];
                    $kodeInduk = $prodiData['id_induk_sms'] ?? null;

                    // Menentukan Jenjang berdasarkan mapping
                    $jenjang = $mappingJenjang[$kodeProdi] ?? null;

                    // Cari parent (Fakultas)
                    $fakultasId = null;
                    if ($kodeInduk) {
                        $parentFakultas = Fakultas::where('kode', $kodeInduk)->first();
                        if ($parentFakultas) {
                            $fakultasId = $parentFakultas->id;
                        }
                    }

                    Prodi::updateOrCreate(
                        ['kode' => $kodeProdi],
                        [
                            'nama' => $prodiData['nm_lemb'],
                            'jenjang' => $jenjang,
                            'fakultas_id' => $fakultasId,
                            'aktif' => true
                        ]
                    );
                    $suksesProdi++;
                }
                $this->command->info('Berhasil sinkronisasi ' . $suksesProdi . ' Program Studi.');
            } else {
                $this->command->error('Gagal mengambil data Program Studi.');
            }

            $this->command->info('Selesai.');

        } catch (\Exception $e) {
            $this->command->error('Gagal memproses sinkronisasi API: ' . $e->getMessage());
        }
    }
}
