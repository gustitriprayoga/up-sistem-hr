<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Koordinat Universitas Pahlawan Tuanku Tambusai, Bangkinang, Kampar, Riau
            ['key' => 'campus_latitude', 'value' => '0.334463', 'grup' => 'presensi'],
            ['key' => 'campus_longitude', 'value' => '101.025305', 'grup' => 'presensi'],
            ['key' => 'campus_radius', 'value' => '200', 'grup' => 'presensi'], // Radius 200m untuk toleransi GPS error
            ['key' => 'grace_period', 'value' => '15', 'grup' => 'presensi'],
            ['key' => 'late_fee_per_minute', 'value' => '1000', 'grup' => 'payroll'],
        ];

        foreach ($settings as $setting) {
            \App\Models\Pengaturan::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
