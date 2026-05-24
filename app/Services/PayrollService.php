<?php

namespace App\Services;

use App\Models\Penggajian;
use App\Models\DetailPenggajian;
use App\Models\ItemPenggajian;
use App\Models\UserDetail;
use App\Models\KonfigurasiGajiPegawai;
use App\Models\Pengaturan;
use App\Models\RekapitulasiPresensi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PayrollService
{
    /**
     * Generate payroll for a specific month and year.
     */
    public function generatePayroll($bulan, $tahun, $dibuatOlehId)
    {
        return DB::transaction(function () use ($bulan, $tahun, $dibuatOlehId) {
            // 1. Buat atau ambil header penggajian
            $penggajian = Penggajian::firstOrCreate(
                ['bulan' => $bulan, 'tahun' => $tahun],
                [
                    'status' => 'draft',
                    'dibuat_oleh' => $dibuatOlehId
                ]
            );

            if ($penggajian->status !== 'draft') {
                throw new \Exception("Periode gaji ini sudah dikunci atau diproses.");
            }

            // 2. Ambil semua pegawai aktif
            $pegawais = UserDetail::where('aktif', true)->get();

            foreach ($pegawais as $pegawai) {
                $this->calculateEmployeePayroll($penggajian, $pegawai);
            }

            return $penggajian;
        });
    }

    /**
     * Calculate individual employee payroll.
     */
    public function calculateEmployeePayroll(Penggajian $penggajian, UserDetail $pegawai)
    {
        // Ambil konfigurasi gaji yang aktif untuk pegawai ini
        $configs = KonfigurasiGajiPegawai::with('komponenGaji')
            ->where('user_detail_id', $pegawai->id)
            ->where('aktif', true)
            ->get();

        $totalPendapatan = 0;
        $totalPotongan = 0;
        $gajiPokok = 0;
        $potonganBpjsKes = 0;
        $potonganBpjsTk = 0;
        $pajakPph21 = 0;

        // Cari atau buat detail penggajian
        $detail = DetailPenggajian::updateOrCreate(
            [
                'penggajian_id' => $penggajian->id,
                'user_detail_id' => $pegawai->id
            ],
            [
                'no_rekening_tujuan' => $pegawai->no_rekening,
                'bank_tujuan' => $pegawai->bank?->nama,
            ]
        );

        // Hapus item lama jika ada (re-kalkulasi)
        $detail->items()->delete();

        foreach ($configs as $config) {
            $komponen = $config->komponenGaji;
            $nilai = (float) $config->nilai;

            // Simpan ke item_penggajian
            ItemPenggajian::create([
                'detail_penggajian_id' => $detail->id,
                'komponen_gaji_id' => $komponen->id,
                'nama_komponen' => $komponen->nama,
                'jenis' => $komponen->jenis,
                'nilai' => $nilai,
            ]);

            if ($komponen->jenis === 'pendapatan') {
                $totalPendapatan += $nilai;
                if ($komponen->kode === 'GAPOK') {
                    $gajiPokok = $nilai;
                }
            } else {
                $totalPotongan += $nilai;
                
                // Track spesifik potongan untuk kolom di detail_penggajian
                if ($komponen->kode === 'POT_BPJS_KES') {
                    $potonganBpjsKes = $nilai;
                } elseif ($komponen->kode === 'POT_BPJS_TK') {
                    $potonganBpjsTk = $nilai;
                } elseif ($komponen->kode === 'POT_PPH21') {
                    $pajakPph21 = $nilai;
                }
            }
        }

        // --- Logika Potongan Presensi (Otomatis) ---
        $rekap = RekapitulasiPresensi::where('user_detail_id', $pegawai->id)
            ->where('bulan', $penggajian->bulan)
            ->where('tahun', $penggajian->tahun)
            ->first();

        if ($rekap && $rekap->total_menit_terlambat > 0) {
            $dendaPerMenit = (float) Pengaturan::getValue('late_fee_per_minute', 0);
            $totalDenda = $rekap->total_menit_terlambat * $dendaPerMenit;

            if ($totalDenda > 0) {
                // Cari komponen POT_LATE
                $komponenLate = \App\Models\KomponenGaji::where('kode', 'POT_LATE')->first();
                
                if ($komponenLate) {
                    ItemPenggajian::create([
                        'detail_penggajian_id' => $detail->id,
                        'komponen_gaji_id' => $komponenLate->id,
                        'nama_komponen' => $komponenLate->nama . ' (' . $rekap->total_menit_terlambat . ' menit)',
                        'jenis' => $komponenLate->jenis,
                        'nilai' => $totalDenda,
                    ]);

                    $totalPotongan += $totalDenda;
                }
            }
        }
        // --- End Logika Potongan Presensi ---

        // Update detail totals
        $detail->update([
            'gaji_pokok' => $gajiPokok,
            'total_pendapatan' => $totalPendapatan,
            'total_potongan' => $totalPotongan,
            'gaji_bersih' => $totalPendapatan - $totalPotongan,
            'pajak_pph21' => $pajakPph21,
            'potongan_bpjs_kes' => $potonganBpjsKes,
            'potongan_bpjs_tk' => $potonganBpjsTk,
        ]);

        return $detail;
    }
}
