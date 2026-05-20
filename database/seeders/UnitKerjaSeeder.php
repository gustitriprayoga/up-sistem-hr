<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UnitKerja;

class UnitKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Rektorat (Root)
        $rektorat = UnitKerja::create([
            'kode' => 'REKTORAT',
            'nama' => 'Rektorat',
            'jenis' => 'rektorat',
            'parent_id' => null,
            'aktif' => true,
        ]);

        // 2. Biro-biro (under Rektorat)
        $biroAkademik = UnitKerja::create([
            'kode' => 'BIRO-AK',
            'nama' => 'Biro Akademik',
            'jenis' => 'biro',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        $biroKeuangan = UnitKerja::create([
            'kode' => 'BIRO-KEU',
            'nama' => 'Biro Keuangan',
            'jenis' => 'biro',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        $biroKepegawaian = UnitKerja::create([
            'kode' => 'BIRO-KEP',
            'nama' => 'Biro Kepegawaian',
            'jenis' => 'biro',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        $biroAU = UnitKerja::create([
            'kode' => 'BIRO-AU',
            'nama' => 'Biro Administrasi Umum',
            'jenis' => 'biro',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        $biroKemahasiswaan = UnitKerja::create([
            'kode' => 'BIRO-MAWA',
            'nama' => 'Biro Kemahasiswaan',
            'jenis' => 'biro',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        // 3. Lembaga (under Rektorat)
        $lppm = UnitKerja::create([
            'kode' => 'LPPM',
            'nama' => 'Lembaga Penelitian dan Pengabdian Masyarakat',
            'jenis' => 'lembaga',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        $lpm = UnitKerja::create([
            'kode' => 'LPM',
            'nama' => 'Lembaga Penjaminan Mutu',
            'jenis' => 'lembaga',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        // 4. UPT (under Rektorat)
        $uptPerpus = UnitKerja::create([
            'kode' => 'UPT-PERPUS',
            'nama' => 'UPT Perpustakaan',
            'jenis' => 'upt',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        $uptTI = UnitKerja::create([
            'kode' => 'UPT-TI',
            'nama' => 'UPT Teknologi Informasi',
            'jenis' => 'upt',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        $uptBahasa = UnitKerja::create([
            'kode' => 'UPT-BAHASA',
            'nama' => 'UPT Bahasa',
            'jenis' => 'upt',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        // 5. Fakultas (under Rektorat) - Contoh struktur
        $ft = UnitKerja::create([
            'kode' => 'FT',
            'nama' => 'Fakultas Teknik',
            'jenis' => 'fakultas',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        $fik = UnitKerja::create([
            'kode' => 'FIK',
            'nama' => 'Fakultas Ilmu Kesehatan',
            'jenis' => 'fakultas',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        $fkip = UnitKerja::create([
            'kode' => 'FKIP',
            'nama' => 'Fakultas Keguruan dan Ilmu Pendidikan',
            'jenis' => 'fakultas',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        $fh = UnitKerja::create([
            'kode' => 'FH',
            'nama' => 'Fakultas Hukum',
            'jenis' => 'fakultas',
            'parent_id' => $rektorat->id,
            'aktif' => true,
        ]);

        // 6. Jurusan/Prodi (under Fakultas) - Contoh
        UnitKerja::create([
            'kode' => 'TI',
            'nama' => 'Program Studi Teknik Informatika',
            'jenis' => 'jurusan',
            'parent_id' => $ft->id,
            'aktif' => true,
        ]);

        UnitKerja::create([
            'kode' => 'SI',
            'nama' => 'Program Studi Sistem Informasi',
            'jenis' => 'jurusan',
            'parent_id' => $ft->id,
            'aktif' => true,
        ]);

        UnitKerja::create([
            'kode' => 'TE',
            'nama' => 'Program Studi Teknik Elektro',
            'jenis' => 'jurusan',
            'parent_id' => $ft->id,
            'aktif' => true,
        ]);

        UnitKerja::create([
            'kode' => 'KESMAS',
            'nama' => 'Program Studi Kesehatan Masyarakat',
            'jenis' => 'jurusan',
            'parent_id' => $fik->id,
            'aktif' => true,
        ]);

        UnitKerja::create([
            'kode' => 'KEPERAWATAN',
            'nama' => 'Program Studi Keperawatan',
            'jenis' => 'jurusan',
            'parent_id' => $fik->id,
            'aktif' => true,
        ]);

        UnitKerja::create([
            'kode' => 'PGSD',
            'nama' => 'Program Studi Pendidikan Guru Sekolah Dasar',
            'jenis' => 'jurusan',
            'parent_id' => $fkip->id,
            'aktif' => true,
        ]);

        UnitKerja::create([
            'kode' => 'PJKR',
            'nama' => 'Program Studi Pendidikan Jasmani Kesehatan dan Rekreasi',
            'jenis' => 'jurusan',
            'parent_id' => $fkip->id,
            'aktif' => true,
        ]);

        $this->command->info('Unit Kerja seeder completed successfully!');
        $this->command->info('Created: 1 Rektorat, 5 Biro, 2 Lembaga, 3 UPT, 4 Fakultas, 7 Prodi');
    }
}
