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

            // BPJS - Persentase potongan pegawai
            ['key' => 'bpjs_kes_rate_pegawai', 'value' => '0.01', 'grup' => 'payroll'],      // 1%
            ['key' => 'bpjs_tk_jht_rate_pegawai', 'value' => '0.02', 'grup' => 'payroll'],   // 2%
            ['key' => 'bpjs_tk_jp_rate_pegawai', 'value' => '0.01', 'grup' => 'payroll'],    // 1%

            // Nominal per hari berdasarkan kehadiran
            ['key' => 'uang_makan_per_hari', 'value' => '25000', 'grup' => 'payroll'],
            ['key' => 'uang_transport_per_hari', 'value' => '20000', 'grup' => 'payroll'],
            ['key' => 'potongan_alpha_per_hari', 'value' => '100000', 'grup' => 'payroll'],
        ];

        foreach ($settings as $setting) {
            \App\Models\Pengaturan::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
