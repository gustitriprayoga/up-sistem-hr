<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Define Roles
        $admin = Role::updateOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $pimpinanHr = Role::updateOrCreate(['name' => 'pimpinan_hr', 'guard_name' => 'web']);
        $dosen = Role::updateOrCreate(['name' => 'dosen', 'guard_name' => 'web']);
        $pegawai = Role::updateOrCreate(['name' => 'pegawai', 'guard_name' => 'web']);
        $mahasiswa = Role::updateOrCreate(['name' => 'mahasiswa', 'guard_name' => 'web']);

        // Check or create our test user
        $testUser = User::firstOrCreate(
            ['username' => '1855201011'],
            [
                'name' => 'Admin Testing',
                'email' => 'admin@universitaspahlawan.ac.id',
                'password' => bcrypt('1855201011'),
                'aktif' => true
            ]
        );

        if ($testUser) {
            // Assign admin and mahasiswa role for testing purposes
            $testUser->assignRole([$admin, $mahasiswa]);
            $this->command->info('Role admin dan mahasiswa berhasil diberikan ke user 1855201011.');
        }
    }
}



