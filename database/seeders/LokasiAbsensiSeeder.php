<?php

namespace Database\Seeders;

use App\Models\LokasiAbsensi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LokasiAbsensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Hapus data lama jika ada
        LokasiAbsensi::truncate();
        
        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $lokasi = [
            [
                'nama' => 'Kampus Utama',
                'alamat' => 'Jl. Tuanku Tambusai No. 23, Bangkinang Kota, Kabupaten Kampar, Riau',
                'latitude' => 0.3147803463674185,
                'longitude' => 101.03534871119405,
                'radius' => 150,
                'aktif' => true,
                'urutan' => 1,
            ],
            [
                'nama' => 'Kampus 2',
                'alamat' => 'Pekanbaru, Riau',
                'latitude' => 0.46371472599020613,
                'longitude' => 101.36546668520879,
                'radius' => 150,
                'aktif' => true,
                'urutan' => 2,
            ],
            [
                'nama' => 'Lokasi Wisuda',
                'alamat' => 'Lokasi Wisuda, Riau',
                'latitude' => 0.4980914534318883,
                'longitude' => 101.41754972883872,
                'radius' => 150,
                'aktif' => true,
                'urutan' => 3,
            ],
        ];

        foreach ($lokasi as $item) {
            LokasiAbsensi::create($item);
        }

        $this->command->info('✅ Lokasi absensi berhasil dibuat: ' . count($lokasi) . ' lokasi');
        $this->command->info('   • Kampus Utama (0.3148, 101.0353) - Radius 150m');
        $this->command->info('   • Kampus 2 (0.4637, 101.3655) - Radius 150m');
        $this->command->info('   • Lokasi Wisuda (0.4981, 101.4175) - Radius 150m');
    }
}
