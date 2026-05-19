<?php

namespace Database\Seeders;

use App\Models\LokasiAbsensi;
use Illuminate\Database\Seeder;

class LokasiAbsensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lokasi = [
            [
                'nama' => 'Kampus Utama - Bangkinang',
                'alamat' => 'Jl. Tuanku Tambusai No. 23, Bangkinang Kota, Kabupaten Kampar, Riau 28412',
                'latitude' => 0.334463,
                'longitude' => 101.025305,
                'radius' => 200,
                'aktif' => true,
                'urutan' => 1,
            ],
            [
                'nama' => 'Kampus 2 - Pekanbaru',
                'alamat' => 'Pekanbaru, Riau',
                'latitude' => 0.5354,
                'longitude' => 101.4196,
                'radius' => 300,
                'aktif' => true,
                'urutan' => 2,
            ],
        ];

        foreach ($lokasi as $item) {
            LokasiAbsensi::create($item);
        }

        $this->command->info('Lokasi absensi berhasil dibuat: ' . count($lokasi) . ' lokasi');
    }
}
