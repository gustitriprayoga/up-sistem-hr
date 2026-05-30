<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agama;
use App\Models\Golongan;
use App\Models\Jabatan;
use App\Models\StatusKepegawaian;
use App\Models\Bank;
use App\Models\Pendidikan;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Menyemai Data Master (Agama, Jabatan, Golongan, dll)...');

        // Agama
        $agamas = ['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
        foreach ($agamas as $agama) {
            Agama::firstOrCreate(['nama' => $agama]);
        }

        // Bank
        $banks = [
            ['kode' => 'BRI', 'nama' => 'Bank Rakyat Indonesia'],
            ['kode' => 'BNI', 'nama' => 'Bank Negara Indonesia'],
            ['kode' => 'BSI', 'nama' => 'Bank Syariah Indonesia'],
            ['kode' => 'BCA', 'nama' => 'Bank Central Asia'],
            ['kode' => 'MANDIRI', 'nama' => 'Bank Mandiri'],
            ['kode' => 'RIAUKEPRI', 'nama' => 'Bank Riau Kepri Syariah'],
        ];
        foreach ($banks as $bank) {
            Bank::firstOrCreate(['kode' => $bank['kode']], ['nama' => $bank['nama']]);
        }

        // Jabatan
        $jabatans = [
            ['kode' => 'REKTOR', 'nama' => 'Rektor', 'jenis' => 'struktural'],
            ['kode' => 'WAREK_1', 'nama' => 'Wakil Rektor 1', 'jenis' => 'struktural'],
            ['kode' => 'WAREK_2', 'nama' => 'Wakil Rektor 2', 'jenis' => 'struktural'],
            ['kode' => 'DEKAN', 'nama' => 'Dekan Fakultas', 'jenis' => 'struktural'],
            ['kode' => 'KAPRODI', 'nama' => 'Ketua Program Studi', 'jenis' => 'struktural'],
            ['kode' => 'DSN', 'nama' => 'Dosen Tetap', 'jenis' => 'dosen'],
            ['kode' => 'DSN_LB', 'nama' => 'Dosen Luar Biasa', 'jenis' => 'dosen'],
            ['kode' => 'TENDIK', 'nama' => 'Tenaga Kependidikan / Staf', 'jenis' => 'tendik'],
            ['kode' => 'KABAG', 'nama' => 'Kepala Bagian', 'jenis' => 'struktural'],
        ];
        foreach ($jabatans as $jabatan) {
            Jabatan::firstOrCreate(['kode' => $jabatan['kode']], [
                'nama' => $jabatan['nama'],
                'jenis' => $jabatan['jenis']
            ]);
        }

        // Golongan (Standar Gaji Pokok)
        $golongans = [
            ['kode' => 'III/a', 'nama' => 'Penata Muda', 'pangkat' => 'Asisten Ahli', 'min' => 2579400, 'max' => 4236400],
            ['kode' => 'III/b', 'nama' => 'Penata Muda Tingkat I', 'pangkat' => 'Asisten Ahli', 'min' => 2688500, 'max' => 4415600],
            ['kode' => 'III/c', 'nama' => 'Penata', 'pangkat' => 'Lektor', 'min' => 2802300, 'max' => 4602400],
            ['kode' => 'III/d', 'nama' => 'Penata Tingkat I', 'pangkat' => 'Lektor', 'min' => 2920800, 'max' => 4797000],
            ['kode' => 'IV/a', 'nama' => 'Pembina', 'pangkat' => 'Lektor Kepala', 'min' => 3044300, 'max' => 5000000],
            ['kode' => 'IV/b', 'nama' => 'Pembina Tingkat I', 'pangkat' => 'Lektor Kepala', 'min' => 3173100, 'max' => 5211500],
            ['kode' => 'IV/c', 'nama' => 'Pembina Utama Muda', 'pangkat' => 'Lektor Kepala', 'min' => 3307300, 'max' => 5431900],
            ['kode' => 'IV/d', 'nama' => 'Pembina Utama Madya', 'pangkat' => 'Guru Besar', 'min' => 3447200, 'max' => 5661700],
            ['kode' => 'IV/e', 'nama' => 'Pembina Utama', 'pangkat' => 'Guru Besar', 'min' => 3593100, 'max' => 5901200],
        ];
        foreach ($golongans as $golongan) {
            Golongan::updateOrCreate(['kode' => $golongan['kode']], [
                'nama' => $golongan['nama'],
                'pangkat' => $golongan['pangkat'],
                'gaji_pokok_min' => $golongan['min'],
                'gaji_pokok_max' => $golongan['max'],
            ]);
        }

        // Pendidikan
        $pendidikans = [
            ['kode' => 'SD', 'nama' => 'SD / Sederajat', 'urutan' => 1],
            ['kode' => 'SMP', 'nama' => 'SMP / Sederajat', 'urutan' => 2],
            ['kode' => 'SMA', 'nama' => 'SMA / SMK / Sederajat', 'urutan' => 3],
            ['kode' => 'D3', 'nama' => 'Diploma III (D3)', 'urutan' => 4],
            ['kode' => 'D4', 'nama' => 'Diploma IV (D4)', 'urutan' => 5],
            ['kode' => 'S1', 'nama' => 'Sarjana (S1)', 'urutan' => 6],
            ['kode' => 'S2', 'nama' => 'Magister (S2)', 'urutan' => 7],
            ['kode' => 'S3', 'nama' => 'Doktor (S3)', 'urutan' => 8],
            ['kode' => 'PROFESI', 'nama' => 'Pendidikan Profesi', 'urutan' => 9],
        ];
        foreach ($pendidikans as $pend) {
            Pendidikan::firstOrCreate(['kode' => $pend['kode']], [
                'nama' => $pend['nama'],
                'urutan' => $pend['urutan']
            ]);
        }

        $this->command->info('Data Master Selesai Disemai.');
    }
}
