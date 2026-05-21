<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $shifts = [
            [
                'nama' => 'Shift Pagi',
                'kode' => 'SHIFT-PAGI',
                'jam_masuk' => '07:30',
                'jam_keluar' => '16:00',
                'toleransi_terlambat' => 15,
                'warna' => '#f59e0b',
                'deskripsi' => 'Jam kerja standar pagi',
                'aktif' => true,
            ],
            [
                'nama' => 'Shift Siang',
                'kode' => 'SHIFT-SIANG',
                'jam_masuk' => '13:00',
                'jam_keluar' => '21:00',
                'toleransi_terlambat' => 15,
                'warna' => '#3b82f6',
                'deskripsi' => 'Shift sore hingga malam',
                'aktif' => true,
            ],
            [
                'nama' => 'Shift Malam',
                'kode' => 'SHIFT-MALAM',
                'jam_masuk' => '22:00',
                'jam_keluar' => '06:00',
                'toleransi_terlambat' => 30,
                'lintas_hari' => true,
                'warna' => '#6366f1',
                'deskripsi' => 'Shift malam lintas hari, untuk satpam/keamanan',
                'aktif' => true,
            ],
            [
                'nama' => 'Shift Reguler',
                'kode' => 'SHIFT-REGULER',
                'jam_masuk' => '08:00',
                'jam_keluar' => '17:00',
                'toleransi_terlambat' => 15,
                'warna' => '#10b981',
                'deskripsi' => 'Jam kerja kantoran 8 jam dengan istirahat',
                'aktif' => true,
            ],
        ];

        foreach ($shifts as $shift) {
            Shift::updateOrCreate(['kode' => $shift['kode']], $shift);
        }
    }
}
