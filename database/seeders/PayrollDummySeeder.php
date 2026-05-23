<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserDetail;
use App\Models\KomponenGaji;
use App\Models\KonfigurasiGajiPegawai;
use App\Services\PayrollService;
use App\Models\User;

class PayrollDummySeeder extends Seeder
{
    public function run(): void
    {
        $pegawais = UserDetail::all();
        $komponens = KomponenGaji::all();
        $admin = User::role('admin')->first();

        if ($pegawais->isEmpty() || $komponens->isEmpty()) {
            $this->command->error('Pegawai atau Komponen Gaji kosong. Jalankan PegawaiDummySeeder dan KomponenGajiSeeder dulu.');
            return;
        }

        // 1. Setup Konfigurasi Gaji untuk tiap pegawai dummy
        foreach ($pegawais as $pegawai) {
            $isDosen = $pegawai->user->hasRole('dosen');
            
            foreach ($komponens as $komponen) {
                $nilai = 0;
                $aktif = true;

                switch ($komponen->kode) {
                    case 'GAPOK':
                        $nilai = $isDosen ? 4500000 : 3000000;
                        break;
                    case 'TNJ_JABATAN':
                        $nilai = $isDosen ? 1000000 : 500000;
                        break;
                    case 'TNJ_MAKAN':
                        $nilai = 500000;
                        break;
                    case 'POT_BPJS_KES':
                        $nilai = 150000;
                        break;
                    case 'POT_BPJS_TK':
                        $nilai = 200000;
                        break;
                    case 'POT_PPH21':
                        $nilai = 50000;
                        break;
                    default:
                        $aktif = false;
                        break;
                }

                if ($aktif) {
                    KonfigurasiGajiPegawai::updateOrCreate(
                        [
                            'user_detail_id' => $pegawai->id,
                            'komponen_gaji_id' => $komponen->id
                        ],
                        [
                            'nilai' => $nilai,
                            'berlaku_mulai' => now()->startOfYear(),
                            'aktif' => true
                        ]
                    );
                }
            }
        }

        $this->command->info('Konfigurasi gaji pegawai berhasil disiapkan.');

        // 2. Generate Payroll untuk 2 bulan terakhir (Maret & April 2026)
        $payrollService = app(PayrollService::class);
        $periodes = [
            ['bulan' => 3, 'tahun' => 2026],
            ['bulan' => 4, 'tahun' => 2026],
        ];

        foreach ($periodes as $p) {
            $penggajian = $payrollService->generatePayroll($p['bulan'], $p['tahun'], $admin->id ?? 1);
            
            // Mark as 'selesai' for testing
            $penggajian->update(['status' => 'dibayar', 'tanggal_bayar' => now()]);
            
            // Mark all details as transferred
            $penggajian->details()->update(['sudah_ditransfer' => true]);
        }

        $this->command->info('Berhasil membuat riwayat penggajian dummy untuk Maret & April 2026.');
    }
}
