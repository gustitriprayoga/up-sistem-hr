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
                'nama' => 'Shift Reguler (Dosen & Pegawai)',
                'kode' => 'SHIFT-REGULER',
                'jam_masuk' => '08:00', // Default
                'jam_keluar' => '16:00', // Default
                'toleransi_terlambat' => 15,
                'warna' => '#10b981',
                'deskripsi' => 'Jadwal standar Dosen dan Pegawai',
                'aktif' => true,
                'is_ramadhan' => false,
                'config_harian' => [
                    'senin' => ['masuk' => '08:00', 'keluar' => '16:00'],
                    'selasa' => ['masuk' => '08:00', 'keluar' => '16:00'],
                    'rabu' => ['masuk' => '08:00', 'keluar' => '16:00'],
                    'kamis' => ['masuk' => '08:00', 'keluar' => '16:00'],
                    'jumat' => ['masuk' => '08:00', 'keluar' => '11:30'],
                    'sabtu' => ['masuk' => '08:00', 'keluar' => '15:30'],
                    'minggu' => null,
                ],
            ],
            [
                'nama' => 'Shift Reguler Ramadhan',
                'kode' => 'SHIFT-RAMADHAN',
                'jam_masuk' => '08:30', // Default
                'jam_keluar' => '15:00', // Default
                'toleransi_terlambat' => 15,
                'warna' => '#f59e0b',
                'deskripsi' => 'Jadwal Dosen dan Pegawai selama bulan Ramadhan',
                'aktif' => false,
                'is_ramadhan' => true,
                'config_harian' => [
                    'senin' => ['masuk' => '08:30', 'keluar' => '15:00'],
                    'selasa' => ['masuk' => '08:30', 'keluar' => '15:00'],
                    'rabu' => ['masuk' => '08:30', 'keluar' => '15:00'],
                    'kamis' => ['masuk' => '08:30', 'keluar' => '15:00'],
                    'jumat' => ['masuk' => '08:30', 'keluar' => '11:00'],
                    'sabtu' => ['masuk' => '08:30', 'keluar' => '15:00'],
                    'minggu' => null,
                ],
            ],
            [
                'nama' => 'Shift Satpam Pagi',
                'kode' => 'SHIFT-SATPAM-PAGI',
                'jam_masuk' => '07:30',
                'jam_keluar' => '15:30',
                'toleransi_terlambat' => 15,
                'warna' => '#3b82f6',
                'deskripsi' => 'Shift pagi untuk Satpam',
                'aktif' => true,
                'is_ramadhan' => false,
                'config_harian' => null,
            ],
            [
                'nama' => 'Shift Satpam Siang',
                'kode' => 'SHIFT-SATPAM-SIANG',
                'jam_masuk' => '15:30',
                'jam_keluar' => '23:30',
                'toleransi_terlambat' => 15,
                'warna' => '#6366f1',
                'deskripsi' => 'Shift siang untuk Satpam',
                'aktif' => true,
                'is_ramadhan' => false,
                'config_harian' => null,
            ],
            [
                'nama' => 'Shift Satpam Malam',
                'kode' => 'SHIFT-SATPAM-MALAM',
                'jam_masuk' => '23:30',
                'jam_keluar' => '07:30',
                'toleransi_terlambat' => 15,
                'lintas_hari' => true,
                'warna' => '#1e1b4b',
                'deskripsi' => 'Shift malam untuk Satpam',
                'aktif' => true,
                'is_ramadhan' => false,
                'config_harian' => null,
            ],
        ];

        foreach ($shifts as $shift) {
            Shift::updateOrCreate(['kode' => $shift['kode']], $shift);
        }
    }
}
