<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\UnitKerja;
use App\Models\Jabatan;
use Illuminate\Support\Str;

class PegawaiDummySeeder extends Seeder
{
    public function run(): void
    {
        $units = UnitKerja::all();
        $jabatans = Jabatan::all();

        if ($units->isEmpty() || $jabatans->isEmpty()) {
            $this->command->error('Unit Kerja atau Jabatan masih kosong. Pastikan MasterDataSeeder sudah dijalankan.');
            return;
        }

        $pegawaiData = [
            ['nama' => 'Budi Santoso', 'username' => '19800101', 'jabatan' => 'DSN', 'unit' => 'Fakultas Teknik'],
            ['nama' => 'Siti Aminah', 'username' => '19850202', 'jabatan' => 'DSN', 'unit' => 'Fakultas Kesehatan'],
            ['nama' => 'Andi Wijaya', 'username' => '19900303', 'jabatan' => 'TENDIK', 'unit' => 'Bagian Keuangan'],
            ['nama' => 'Rina Permata', 'username' => '19950404', 'jabatan' => 'TENDIK', 'unit' => 'Bagian Kepegawaian'],
        ];

        foreach ($pegawaiData as $data) {
            $unit = UnitKerja::where('nama', 'like', '%' . $data['unit'] . '%')->first() ?? $units->random();
            $jabatan = Jabatan::where('kode', $data['jabatan'])->first() ?? $jabatans->random();

            $userDetail = UserDetail::create([
                'nama_lengkap' => $data['nama'],
                'nik' => '12345678' . $data['username'],
                'no_rekening' => '8800' . rand(1000, 9999),
                'aktif' => true,
            ]);

            User::create([
                'name' => $data['nama'],
                'username' => $data['username'],
                'email' => Str::slug($data['nama']) . '@example.com',
                'password' => bcrypt('password'),
                'user_detail_id' => $userDetail->id,
                'aktif' => true,
            ])->assignRole($data['jabatan'] === 'DSN' ? 'dosen' : 'pegawai');
        }

        $this->command->info('Berhasil membuat 4 pegawai dummy.');
    }
}
