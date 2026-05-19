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
            ['key' => 'campus_latitude', 'value' => '0.334463', 'grup' => 'presensi'],
            ['key' => 'campus_longitude', 'value' => '101.025305', 'grup' => 'presensi'],
            ['key' => 'campus_radius', 'value' => '100', 'grup' => 'presensi'],
            ['key' => 'grace_period', 'value' => '15', 'grup' => 'presensi'],
        ];

        foreach ($settings as $setting) {
            \App\Models\Pengaturan::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
