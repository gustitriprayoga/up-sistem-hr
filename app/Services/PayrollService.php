<?php

namespace App\Services;

use App\Models\Penggajian;
use App\Models\DetailPenggajian;
use App\Models\ItemPenggajian;
use App\Models\KomponenGaji;
use App\Models\UserDetail;
use App\Models\KonfigurasiGajiPegawai;
use App\Models\Pengaturan;
use App\Models\RekapitulasiPresensi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PayrollService
{
    /**
     * Generate payroll for a specific month and year.
     */
    public function generatePayroll($bulan, $tahun, $dibuatOlehId)
    {
        return DB::transaction(function () use ($bulan, $tahun, $dibuatOlehId) {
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

            $pegawais = UserDetail::where('aktif', true)->get();

            foreach ($pegawais as $pegawai) {
                $this->calculateEmployeePayroll($penggajian, $pegawai);
            }

            return $penggajian;
        });
    }

    /**
     * Calculate individual employee payroll.
     * 
     * Flow:
     * 1. Proses komponen gaji dari konfigurasi manual (GAPOK, TNJ_JABATAN, dll)
     * 2. Auto-calculate Uang Makan & Transportasi berdasarkan kehadiran
     * 3. Auto-calculate Potongan Keterlambatan & Alpha dari presensi
     * 4. Auto-calculate BPJS Kesehatan & Ketenagakerjaan (persentase × gaji pokok)
     * 5. Auto-calculate PPh21 dengan metode TER (Tarif Efektif Rata-rata)
     */
    public function calculateEmployeePayroll(Penggajian $penggajian, UserDetail $pegawai)
    {
        // Ambil konfigurasi gaji yang aktif
        $configs = KonfigurasiGajiPegawai::with('komponenGaji')
            ->where('user_detail_id', $pegawai->id)
            ->where('aktif', true)
            ->get();

        $totalPendapatan = 0;
        $totalPotongan = 0;
        $gajiPokok = 0;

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

        // Hapus item lama (re-kalkulasi)
        $detail->items()->delete();

        // =========================================================
        // TAHAP 1: Proses komponen dari konfigurasi manual
        // =========================================================
        // Kode komponen yang akan di-auto-calculate (skip dari manual)
        $autoCalcCodes = ['POT_BPJS_KES', 'POT_BPJS_TK', 'POT_PPH21'];

        foreach ($configs as $config) {
            $komponen = $config->komponenGaji;

            // Skip komponen yang akan di-auto-calculate
            if (in_array($komponen->kode, $autoCalcCodes)) {
                continue;
            }

            $nilai = (float) $config->nilai;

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
            }
        }

        // =========================================================
        // TAHAP 2: Auto-calculate dari data Presensi
        // =========================================================
        $rekap = RekapitulasiPresensi::where('user_detail_id', $pegawai->id)
            ->where('bulan', $penggajian->bulan)
            ->where('tahun', $penggajian->tahun)
            ->first();

        if ($rekap) {
            // --- Uang Makan berdasarkan kehadiran ---
            $uangMakanPerHari = (float) Pengaturan::getValue('uang_makan_per_hari', 0);
            if ($uangMakanPerHari > 0 && $rekap->hadir > 0) {
                $totalUangMakan = $rekap->hadir * $uangMakanPerHari;
                $kompUangMakan = KomponenGaji::where('kode', 'UANG_MAKAN')->first();

                if ($kompUangMakan) {
                    ItemPenggajian::create([
                        'detail_penggajian_id' => $detail->id,
                        'komponen_gaji_id' => $kompUangMakan->id,
                        'nama_komponen' => $kompUangMakan->nama . ' (' . $rekap->hadir . ' hari)',
                        'jenis' => 'pendapatan',
                        'nilai' => $totalUangMakan,
                    ]);
                    $totalPendapatan += $totalUangMakan;
                }
            }

            // --- Uang Transportasi berdasarkan kehadiran ---
            $uangTransportPerHari = (float) Pengaturan::getValue('uang_transport_per_hari', 0);
            if ($uangTransportPerHari > 0 && $rekap->hadir > 0) {
                $totalTransport = $rekap->hadir * $uangTransportPerHari;
                $kompTransport = KomponenGaji::where('kode', 'UANG_TRANSPORT')->first();

                if ($kompTransport) {
                    ItemPenggajian::create([
                        'detail_penggajian_id' => $detail->id,
                        'komponen_gaji_id' => $kompTransport->id,
                        'nama_komponen' => $kompTransport->nama . ' (' . $rekap->hadir . ' hari)',
                        'jenis' => 'pendapatan',
                        'nilai' => $totalTransport,
                    ]);
                    $totalPendapatan += $totalTransport;
                }
            }

            // --- Potongan Keterlambatan ---
            if ($rekap->total_menit_terlambat > 0) {
                $dendaPerMenit = (float) Pengaturan::getValue('late_fee_per_minute', 1000);
                $totalDenda = $rekap->total_menit_terlambat * $dendaPerMenit;

                if ($totalDenda > 0) {
                    $kompLate = KomponenGaji::where('kode', 'POT_LATE')->first();
                    if ($kompLate) {
                        ItemPenggajian::create([
                            'detail_penggajian_id' => $detail->id,
                            'komponen_gaji_id' => $kompLate->id,
                            'nama_komponen' => $kompLate->nama . ' (' . $rekap->total_menit_terlambat . ' menit)',
                            'jenis' => 'potongan',
                            'nilai' => $totalDenda,
                        ]);
                        $totalPotongan += $totalDenda;
                    }
                }
            }

            // --- Potongan Alpha (Tanpa Keterangan) ---
            $potonganAlphaPerHari = (float) Pengaturan::getValue('potongan_alpha_per_hari', 0);
            if ($potonganAlphaPerHari > 0 && $rekap->alpha > 0) {
                $totalAlpha = $rekap->alpha * $potonganAlphaPerHari;
                $kompAlpha = KomponenGaji::where('kode', 'POT_ALPHA')->first();

                if ($kompAlpha) {
                    ItemPenggajian::create([
                        'detail_penggajian_id' => $detail->id,
                        'komponen_gaji_id' => $kompAlpha->id,
                        'nama_komponen' => $kompAlpha->nama . ' (' . $rekap->alpha . ' hari)',
                        'jenis' => 'potongan',
                        'nilai' => $totalAlpha,
                    ]);
                    $totalPotongan += $totalAlpha;
                }
            }
        }

        // =========================================================
        // TAHAP 3: Auto-calculate BPJS (persentase × gaji pokok)
        // =========================================================
        $potonganBpjsKes = 0;
        $potonganBpjsTk = 0;

        if ($gajiPokok > 0) {
            // --- BPJS Kesehatan (1% dari gaji pokok untuk pegawai) ---
            $bpjsKesRate = (float) Pengaturan::getValue('bpjs_kes_rate_pegawai', 0.01);
            $potonganBpjsKes = round($gajiPokok * $bpjsKesRate);

            if ($potonganBpjsKes > 0) {
                $kompBpjsKes = KomponenGaji::where('kode', 'POT_BPJS_KES')->first();
                if ($kompBpjsKes) {
                    ItemPenggajian::create([
                        'detail_penggajian_id' => $detail->id,
                        'komponen_gaji_id' => $kompBpjsKes->id,
                        'nama_komponen' => $kompBpjsKes->nama . ' (' . ($bpjsKesRate * 100) . '%)',
                        'jenis' => 'potongan',
                        'nilai' => $potonganBpjsKes,
                    ]);
                    $totalPotongan += $potonganBpjsKes;
                }
            }

            // --- BPJS Ketenagakerjaan (JHT 2% + JP 1% = 3% dari gaji pokok) ---
            $bpjsTkJhtRate = (float) Pengaturan::getValue('bpjs_tk_jht_rate_pegawai', 0.02);
            $bpjsTkJpRate = (float) Pengaturan::getValue('bpjs_tk_jp_rate_pegawai', 0.01);
            $potonganBpjsTk = round($gajiPokok * ($bpjsTkJhtRate + $bpjsTkJpRate));

            if ($potonganBpjsTk > 0) {
                $kompBpjsTk = KomponenGaji::where('kode', 'POT_BPJS_TK')->first();
                if ($kompBpjsTk) {
                    ItemPenggajian::create([
                        'detail_penggajian_id' => $detail->id,
                        'komponen_gaji_id' => $kompBpjsTk->id,
                        'nama_komponen' => $kompBpjsTk->nama . ' (JHT ' . ($bpjsTkJhtRate * 100) . '% + JP ' . ($bpjsTkJpRate * 100) . '%)',
                        'jenis' => 'potongan',
                        'nilai' => $potonganBpjsTk,
                    ]);
                    $totalPotongan += $potonganBpjsTk;
                }
            }
        }

        // =========================================================
        // TAHAP 4: Auto-calculate PPh21 dengan TER
        // =========================================================
        $pajakPph21 = 0;
        $brutoSebelumPajak = $totalPendapatan - $totalPotongan + $potonganBpjsKes + $potonganBpjsTk;

        if ($brutoSebelumPajak > 0) {
            $pajakPph21 = $this->calculatePph21Ter($brutoSebelumPajak);

            if ($pajakPph21 > 0) {
                $kompPph = KomponenGaji::where('kode', 'POT_PPH21')->first();
                if ($kompPph) {
                    $terRate = $this->getTerRate($brutoSebelumPajak);
                    ItemPenggajian::create([
                        'detail_penggajian_id' => $detail->id,
                        'komponen_gaji_id' => $kompPph->id,
                        'nama_komponen' => $kompPph->nama . ' (TER ' . ($terRate * 100) . '%)',
                        'jenis' => 'potongan',
                        'nilai' => $pajakPph21,
                    ]);
                    $totalPotongan += $pajakPph21;
                }
            }
        }

        // =========================================================
        // TAHAP 5: Rapel & Bonus (Dihitung SETELAH pajak PPh21 utama)
        // =========================================================
        // 1. Cek Rapel yang belum dibayar
        $rapels = \App\Models\RapelGaji::where('user_detail_id', $pegawai->id)
            ->where('sudah_dibayar', false)
            ->get();
        
        foreach ($rapels as $rapel) {
            $kompRapel = KomponenGaji::where('kode', 'RAPEL')->first();
            ItemPenggajian::create([
                'detail_penggajian_id' => $detail->id,
                'komponen_gaji_id' => $kompRapel->id ?? null,
                'nama_komponen' => 'Rapel: ' . $rapel->keterangan,
                'jenis' => 'pendapatan',
                'nilai' => $rapel->total_rapel,
            ]);
            $totalPendapatan += $rapel->total_rapel;
            $rapel->update(['sudah_dibayar' => true, 'penggajian_id' => $penggajian->id]);
        }

        // 2. Cek Bonus/THR yang belum dibayar untuk periode ini
        $bonuses = \App\Models\BonusGaji::where('user_detail_id', $pegawai->id)
            ->where('sudah_dibayar', false)
            ->where('bulan', $penggajian->bulan)
            ->where('tahun', $penggajian->tahun)
            ->get();

        foreach ($bonuses as $bonus) {
            $kompBonus = KomponenGaji::where('jenis', 'pendapatan')->where('nama', 'like', '%' . $bonus->nama_bonus . '%')->first();
            ItemPenggajian::create([
                'detail_penggajian_id' => $detail->id,
                'komponen_gaji_id' => $kompBonus->id ?? null,
                'nama_komponen' => $bonus->nama_bonus,
                'jenis' => 'pendapatan',
                'nilai' => $bonus->nilai,
            ]);
            $totalPendapatan += $bonus->nilai;
            $bonus->update(['sudah_dibayar' => true, 'penggajian_id' => $penggajian->id]);
        }

        // =========================================================
        // TAHAP 5: Update total di detail penggajian
        // =========================================================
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

    /**
     * Hitung PPh21 menggunakan TER (Tarif Efektif Rata-rata) - PP 58/2023
     * Kategori A: TK/0 atau TK/1 (Tidak Kawin, tanggungan 0-1)
     * 
     * Referensi: Lampiran PP No. 58 Tahun 2023
     */
    private function calculatePph21Ter(float $bruto): float
    {
        $rate = $this->getTerRate($bruto);
        return round($bruto * $rate);
    }

    /**
     * Ambil tarif TER berdasarkan penghasilan bruto bulanan.
     * Kategori A (TK/0, TK/1, K/0) — default untuk simplifikasi.
     */
    private function getTerRate(float $bruto): float
    {
        // TER Bulanan Kategori A (PP 58/2023)
        return match (true) {
            $bruto <= 5400000   => 0,
            $bruto <= 5650000   => 0.0025,
            $bruto <= 5950000   => 0.005,
            $bruto <= 6300000   => 0.0075,
            $bruto <= 6750000   => 0.01,
            $bruto <= 7500000   => 0.0125,
            $bruto <= 8550000   => 0.015,
            $bruto <= 9650000   => 0.0175,
            $bruto <= 10050000  => 0.02,
            $bruto <= 10350000  => 0.0225,
            $bruto <= 10700000  => 0.025,
            $bruto <= 11050000  => 0.03,
            $bruto <= 11600000  => 0.035,
            $bruto <= 12500000  => 0.04,
            $bruto <= 13750000  => 0.05,
            $bruto <= 15100000  => 0.06,
            $bruto <= 16950000  => 0.07,
            $bruto <= 19750000  => 0.08,
            $bruto <= 24150000  => 0.09,
            $bruto <= 26450000  => 0.10,
            $bruto <= 28000000  => 0.11,
            $bruto <= 30050000  => 0.12,
            $bruto <= 32400000  => 0.13,
            $bruto <= 35400000  => 0.14,
            $bruto <= 39100000  => 0.15,
            $bruto <= 43850000  => 0.16,
            $bruto <= 47800000  => 0.17,
            $bruto <= 51400000  => 0.18,
            $bruto <= 56300000  => 0.19,
            $bruto <= 62200000  => 0.20,
            $bruto <= 68600000  => 0.21,
            $bruto <= 77500000  => 0.22,
            $bruto <= 89000000  => 0.23,
            $bruto <= 103000000 => 0.24,
            $bruto <= 125000000 => 0.25,
            $bruto <= 157000000 => 0.26,
            $bruto <= 206000000 => 0.27,
            $bruto <= 337000000 => 0.28,
            $bruto <= 454000000 => 0.29,
            $bruto <= 550000000 => 0.30,
            $bruto <= 695000000 => 0.31,
            $bruto <= 910000000 => 0.32,
            $bruto <= 1400000000 => 0.33,
            default             => 0.34,
        };
    }
}
