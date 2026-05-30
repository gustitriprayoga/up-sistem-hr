<?php

namespace Database\Seeders;

use App\Models\KomponenGaji;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KomponenGajiSeeder extends Seeder
{
    public function run(): void
    {
        $komponen = [
            // Pendapatan Tetap
            [
                'kode' => 'GAPOK',
                'nama' => 'Gaji Pokok',
                'jenis' => 'pendapatan',
                'tipe' => 'tetap',
                'nilai_default' => 0,
                'kena_pajak' => true,
                'kena_bpjs' => true,
                'urutan' => 1,
            ],
            [
                'kode' => 'TUNJ_JAB',
                'nama' => 'Tunjangan Jabatan',
                'jenis' => 'pendapatan',
                'tipe' => 'tetap',
                'nilai_default' => 0,
                'kena_pajak' => true,
                'kena_bpjs' => true,
                'urutan' => 2,
            ],
            [
                'kode' => 'TUNJ_KEL',
                'nama' => 'Tunjangan Keluarga',
                'jenis' => 'pendapatan',
                'tipe' => 'tetap',
                'nilai_default' => 0,
                'kena_pajak' => true,
                'kena_bpjs' => true,
                'urutan' => 3,
            ],
            // Pendapatan Variabel
            [
                'kode' => 'TUNJ_TRANS',
                'nama' => 'Tunjangan Transportasi',
                'jenis' => 'pendapatan',
                'tipe' => 'variabel',
                'nilai_default' => 0,
                'kena_pajak' => true,
                'kena_bpjs' => false,
                'urutan' => 10,
            ],
            [
                'kode' => 'TUNJ_MAKAN',
                'nama' => 'Uang Makan',
                'jenis' => 'pendapatan',
                'tipe' => 'variabel',
                'nilai_default' => 0,
                'kena_pajak' => true,
                'kena_bpjs' => false,
                'urutan' => 11,
            ],
            // Potongan
            [
                'kode' => 'POT_BPJS_KES',
                'nama' => 'BPJS Kesehatan (1%)',
                'jenis' => 'potongan',
                'tipe' => 'persentase',
                'nilai_default' => 1,
                'kena_pajak' => false,
                'kena_bpjs' => false,
                'urutan' => 50,
            ],
            [
                'kode' => 'POT_BPJS_TK',
                'nama' => 'BPJS Ketenagakerjaan (2%)',
                'jenis' => 'potongan',
                'tipe' => 'persentase',
                'nilai_default' => 2,
                'kena_pajak' => false,
                'kena_bpjs' => false,
                'urutan' => 51,
            ],
            [
                'kode' => 'POT_PPH21',
                'nama' => 'PPh 21',
                'jenis' => 'potongan',
                'tipe' => 'variabel',
                'nilai_default' => 0,
                'kena_pajak' => false,
                'kena_bpjs' => false,
                'urutan' => 99,
            ],
            [
                'kode' => 'POT_LATE',
                'nama' => 'Potongan Keterlambatan',
                'jenis' => 'potongan',
                'tipe' => 'variabel',
                'nilai_default' => 0,
                'kena_pajak' => false,
                'kena_bpjs' => false,
                'urutan' => 40,
            ],
            // Komponen Auto-Calculate dari Presensi
            [
                'kode' => 'UANG_MAKAN',
                'nama' => 'Uang Makan (Kehadiran)',
                'jenis' => 'pendapatan',
                'tipe' => 'variabel',
                'nilai_default' => 25000,
                'kena_pajak' => true,
                'kena_bpjs' => false,
                'urutan' => 12,
            ],
            [
                'kode' => 'UANG_TRANSPORT',
                'nama' => 'Uang Transportasi (Kehadiran)',
                'jenis' => 'pendapatan',
                'tipe' => 'variabel',
                'nilai_default' => 20000,
                'kena_pajak' => true,
                'kena_bpjs' => false,
                'urutan' => 13,
            ],
            [
                'kode' => 'POT_ALPHA',
                'nama' => 'Potongan Alpha',
                'jenis' => 'potongan',
                'tipe' => 'variabel',
                'nilai_default' => 100000,
                'kena_pajak' => false,
                'kena_bpjs' => false,
                'urutan' => 41,
            ],
        ];

        foreach ($komponen as $item) {
            KomponenGaji::updateOrCreate(['kode' => $item['kode']], $item);
        }
    }
}
