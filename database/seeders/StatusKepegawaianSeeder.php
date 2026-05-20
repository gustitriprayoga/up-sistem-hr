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
                'id' => Str::uuid()->toString(),
                'kode' => 'PNS',
                'nama' => 'Pegawai Negeri Sipil',
                'deskripsi' => 'Pegawai yang telah diangkat sebagai Pegawai Negeri Sipil oleh pejabat yang berwenang.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid()->toString(),
                'kode' => 'TTY',
                'nama' => 'Tenaga Tetap Yayasan',
                'deskripsi' => 'Pegawai tetap yang diangkat oleh Yayasan Universitas Pahlawan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid()->toString(),
                'kode' => 'TKT',
                'nama' => 'Tenaga Kontrak',
                'deskripsi' => 'Pegawai kontrak dengan perjanjian kerja waktu tertentu.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid()->toString(),
                'kode' => 'HNR',
                'nama' => 'Tenaga Honor',
                'deskripsi' => 'Pegawai honorarium yang dibayar berdasarkan kehadiran atau pekerjaan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid()->toString(),
                'kode' => 'CPNS',
                'nama' => 'Calon Pegawai Negeri Sipil',
                'deskripsi' => 'Pegawai yang sedang dalam masa percobaan sebagai CPNS.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid()->toString(),
                'kode' => 'DPK',
                'nama' => 'Dosen Tidak Tetap',
                'deskripsi' => 'Dosen luar biasa atau dosen tamu yang tidak memiliki status tetap.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid()->toString(),
                'kode' => 'DTT',
                'nama' => 'Dosen Tetap',
                'deskripsi' => 'Dosen dengan status tetap di universitas.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('status_kepegawaian')->insert($statuses);

        $this->command->info('Status Kepegawaian seeded successfully!');
    }
}
