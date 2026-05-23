<?php

namespace Database\Seeders;

use App\Models\KomponenGaji;
use Illuminate\Database\Seeder;

class KomponenGajiSeeder extends Seeder
{
    public function run(): void
    {
        $komponens = [
            // --- PENDAPATAN (INCOME) ---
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
                'kode' => 'TJ_STR',
                'nama' => 'Tunjangan Struktural',
                'jenis' => 'pendapatan',
                'tipe' => 'tetap',
                'nilai_default' => 0,
                'kena_pajak' => true,
                'kena_bpjs' => true,
                'urutan' => 2,
            ],
            [
                'kode' => 'TJ_FUNG',
                'nama' => 'Tunjangan Fungsional',
                'jenis' => 'pendapatan',
                'tipe' => 'tetap',
                'nilai_default' => 0,
                'kena_pajak' => true,
                'kena_bpjs' => true,
                'urutan' => 3,
            ],
            [
                'kode' => 'TJ_KEL',
                'nama' => 'Tunjangan Keluarga',
                'jenis' => 'pendapatan',
                'tipe' => 'tetap',
                'nilai_default' => 0,
                'kena_pajak' => true,
                'kena_bpjs' => true,
                'urutan' => 4,
            ],
            [
                'kode' => 'TJ_TRANS',
                'nama' => 'Tunjangan Transport',
                'jenis' => 'pendapatan',
                'tipe' => 'variabel',
                'nilai_default' => 20000, // Per hari masuk
                'kena_pajak' => false,
                'kena_bpjs' => false,
                'urutan' => 5,
            ],
            [
                'kode' => 'TJ_MAKAN',
                'nama' => 'Tunjangan Makan',
                'jenis' => 'pendapatan',
                'tipe' => 'variabel',
                'nilai_default' => 25000, // Per hari masuk
                'kena_pajak' => false,
                'kena_bpjs' => false,
                'urutan' => 6,
            ],

            // --- POTONGAN (DEDUCTION) ---
            [
                'kode' => 'POT_LATE',
                'nama' => 'Potongan Keterlambatan',
                'jenis' => 'potongan',
                'tipe' => 'variabel',
                'nilai_default' => 2000, // Per menit terlambat
                'kena_pajak' => false,
                'kena_bpjs' => false,
                'urutan' => 20,
            ],
            [
                'kode' => 'BPJS_KES',
                'nama' => 'BPJS Kesehatan (Pegawai)',
                'jenis' => 'potongan',
                'tipe' => 'persentase',
                'nilai_default' => 1, // 1% dari upah
                'kena_pajak' => false,
                'kena_bpjs' => true,
                'urutan' => 21,
            ],
            [
                'kode' => 'BPJS_TK',
                'nama' => 'BPJS Ketenagakerjaan (Pegawai)',
                'jenis' => 'potongan',
                'tipe' => 'persentase',
                'nilai_default' => 2, // 2% dari upah (JHT)
                'kena_pajak' => false,
                'kena_bpjs' => true,
                'urutan' => 22,
            ],
            [
                'kode' => 'PPH21',
                'nama' => 'Pajak PPh 21',
                'jenis' => 'potongan',
                'tipe' => 'variabel',
                'nilai_default' => 0,
                'kena_pajak' => true,
                'kena_bpjs' => false,
                'urutan' => 23,
            ],
            [
                'kode' => 'POT_ABSEN',
                'nama' => 'Potongan Tidak Masuk',
                'jenis' => 'potongan',
                'tipe' => 'variabel',
                'nilai_default' => 0,
                'kena_pajak' => false,
                'kena_bpjs' => false,
                'urutan' => 24,
            ],
        ];

        foreach ($komponens as $komponen) {
            KomponenGaji::updateOrCreate(
                ['kode' => $komponen['kode']],
                $komponen
            );
        }
    }
}
