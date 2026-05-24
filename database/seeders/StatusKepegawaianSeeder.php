<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StatusKepegawaianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [
                'kode' => 'TTY',
                'nama' => 'Tenaga Tetap Yayasan',
                'deskripsi' => 'Pegawai tetap yang diangkat oleh Yayasan Universitas Pahlawan.',
            ],
            [
                'kode' => 'TKT',
                'nama' => 'Tenaga Kontrak',
                'deskripsi' => 'Pegawai kontrak dengan perjanjian kerja waktu tertentu.',
            ],
            [
                'kode' => 'HNR',
                'nama' => 'Tenaga Honor',
                'deskripsi' => 'Pegawai honorarium yang dibayar berdasarkan kehadiran atau pekerjaan.',
            ],
            [
                'kode' => 'CPNS',
                'nama' => 'Calon Pegawai Negeri Sipil',
                'deskripsi' => 'Pegawai yang sedang dalam masa percobaan sebagai CPNS.',
            ],
            [
                'kode' => 'PNS',
                'nama' => 'Pegawai Negeri Sipil (DPK)',
                'deskripsi' => 'Pegawai Negeri Sipil yang dipekerjakan di lingkungan universitas.',
            ],
            [
                'kode' => 'DTT',
                'nama' => 'Dosen Tetap',
                'deskripsi' => 'Dosen dengan status tetap di universitas.',
            ],
            [
                'kode' => 'DLB',
                'nama' => 'Dosen Luar Biasa',
                'deskripsi' => 'Dosen tamu atau luar biasa yang tidak memiliki status tetap.',
            ],
        ];

        foreach ($statuses as $status) {
            \App\Models\StatusKepegawaian::updateOrCreate(
                ['kode' => $status['kode']],
                ['nama' => $status['nama'], 'deskripsi' => $status['deskripsi']]
            );
        }

        $this->command->info('Status Kepegawaian seeded successfully!');
    }
}
