<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Penggajian;
use App\Models\DetailPenggajian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class PayrollReportController extends Controller
{
    /**
     * Export Laporan BPJS Kesehatan
     */
    public function exportBpjsKesehatan(Request $request)
    {
        $penggajianId = $request->input('penggajian_id');
        
        $penggajian = Penggajian::findOrFail($penggajianId);
        $details = DetailPenggajian::with(['userDetail.user', 'userDetail.unitKerja'])
            ->where('penggajian_id', $penggajianId)
            ->get();

        $filename = 'laporan_bpjs_kesehatan_' . $penggajian->bulan . '_' . $penggajian->tahun . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($details, $penggajian) {
            $file = fopen('php://output', 'w');
            
            // BOM untuk UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header
            fputcsv($file, [
                'No',
                'Nama Pegawai',
                'NIP/NIDN',
                'Unit Kerja',
                'Gaji Pokok',
                'Iuran Pegawai (1%)',
                'Iuran Pemberi Kerja (4%)',
                'Total Iuran',
                'Periode'
            ]);

            $no = 1;
            $totalGajiPokok = 0;
            $totalIuranPegawai = 0;
            $totalIuranPemberiKerja = 0;

            foreach ($details as $detail) {
                $gajiPokok = $detail->gaji_pokok;
                $iuranPegawai = $detail->potongan_bpjs_kes; // 1%
                $iuranPemberiKerja = $gajiPokok * 0.04; // 4%
                $totalIuran = $iuranPegawai + $iuranPemberiKerja;

                $totalGajiPokok += $gajiPokok;
                $totalIuranPegawai += $iuranPegawai;
                $totalIuranPemberiKerja += $iuranPemberiKerja;

                fputcsv($file, [
                    $no++,
                    $detail->userDetail->user->name ?? '-',
                    $detail->userDetail->nip ?? $detail->userDetail->nidn ?? '-',
                    $detail->userDetail->unitKerja->nama ?? '-',
                    'Rp ' . number_format((float)$gajiPokok, 0, ',', '.'),
                    'Rp ' . number_format((float)$iuranPegawai, 0, ',', '.'),
                    'Rp ' . number_format((float)$iuranPemberiKerja, 0, ',', '.'),
                    'Rp ' . number_format((float)$totalIuran, 0, ',', '.'),
                    Carbon::create($penggajian->tahun, $penggajian->bulan, 1)->format('F Y')
                ]);
            }

            // Total row
            fputcsv($file, []);
            fputcsv($file, [
                '',
                'TOTAL',
                '',
                '',
                'Rp ' . number_format((float)$totalGajiPokok, 0, ',', '.'),
                'Rp ' . number_format((float)$totalIuranPegawai, 0, ',', '.'),
                'Rp ' . number_format((float)$totalIuranPemberiKerja, 0, ',', '.'),
                'Rp ' . number_format((float)$totalIuranPegawai + $totalIuranPemberiKerja, 0, ',', '.'),
                ''
            ]);

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export Laporan BPJS Ketenagakerjaan
     */
    public function exportBpjsKetenagakerjaan(Request $request)
    {
        $penggajianId = $request->input('penggajian_id');
        
        $penggajian = Penggajian::findOrFail($penggajianId);
        $details = DetailPenggajian::with(['userDetail.user', 'userDetail.unitKerja'])
            ->where('penggajian_id', $penggajianId)
            ->get();

        $filename = 'laporan_bpjs_ketenagakerjaan_' . $penggajian->bulan . '_' . $penggajian->tahun . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($details, $penggajian) {
            $file = fopen('php://output', 'w');
            
            // BOM untuk UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header
            fputcsv($file, [
                'No',
                'Nama Pegawai',
                'NIP/NIDN',
                'Unit Kerja',
                'Gaji Pokok',
                'JHT Pegawai (2%)',
                'JHT Pemberi Kerja (3.7%)',
                'JKK (0.24%)',
                'JKM (0.30%)',
                'JP Pegawai (1%)',
                'JP Pemberi Kerja (2%)',
                'Total Iuran',
                'Periode'
            ]);

            $no = 1;
            $totalGajiPokok = 0;
            $totalJhtPegawai = 0;
            $totalJhtPemberiKerja = 0;
            $totalJkk = 0;
            $totalJkm = 0;
            $totalJpPegawai = 0;
            $totalJpPemberiKerja = 0;

            foreach ($details as $detail) {
                $gajiPokok = $detail->gaji_pokok;
                
                // Komponen BPJS Ketenagakerjaan
                $jhtPegawai = $gajiPokok * 0.02; // 2%
                $jhtPemberiKerja = $gajiPokok * 0.037; // 3.7%
                $jkk = $gajiPokok * 0.0024; // 0.24%
                $jkm = $gajiPokok * 0.003; // 0.30%
                $jpPegawai = $gajiPokok * 0.01; // 1%
                $jpPemberiKerja = $gajiPokok * 0.02; // 2%
                
                $totalIuran = $jhtPegawai + $jhtPemberiKerja + $jkk + $jkm + $jpPegawai + $jpPemberiKerja;

                $totalGajiPokok += $gajiPokok;
                $totalJhtPegawai += $jhtPegawai;
                $totalJhtPemberiKerja += $jhtPemberiKerja;
                $totalJkk += $jkk;
                $totalJkm += $jkm;
                $totalJpPegawai += $jpPegawai;
                $totalJpPemberiKerja += $jpPemberiKerja;

                fputcsv($file, [
                    $no++,
                    $detail->userDetail->user->name ?? '-',
                    $detail->userDetail->nip ?? $detail->userDetail->nidn ?? '-',
                    $detail->userDetail->unitKerja->nama ?? '-',
                    'Rp ' . number_format((float)$gajiPokok, 0, ',', '.'),
                    'Rp ' . number_format((float)$jhtPegawai, 0, ',', '.'),
                    'Rp ' . number_format((float)$jhtPemberiKerja, 0, ',', '.'),
                    'Rp ' . number_format((float)$jkk, 0, ',', '.'),
                    'Rp ' . number_format((float)$jkm, 0, ',', '.'),
                    'Rp ' . number_format((float)$jpPegawai, 0, ',', '.'),
                    'Rp ' . number_format((float)$jpPemberiKerja, 0, ',', '.'),
                    'Rp ' . number_format((float)$totalIuran, 0, ',', '.'),
                    Carbon::create($penggajian->tahun, $penggajian->bulan, 1)->format('F Y')
                ]);
            }

            // Total row
            fputcsv($file, []);
            fputcsv($file, [
                '',
                'TOTAL',
                '',
                '',
                'Rp ' . number_format((float)$totalGajiPokok, 0, ',', '.'),
                'Rp ' . number_format((float)$totalJhtPegawai, 0, ',', '.'),
                'Rp ' . number_format((float)$totalJhtPemberiKerja, 0, ',', '.'),
                'Rp ' . number_format((float)$totalJkk, 0, ',', '.'),
                'Rp ' . number_format((float)$totalJkm, 0, ',', '.'),
                'Rp ' . number_format((float)$totalJpPegawai, 0, ',', '.'),
                'Rp ' . number_format((float)$totalJpPemberiKerja, 0, ',', '.'),
                'Rp ' . number_format(
                    $totalJhtPegawai + $totalJhtPemberiKerja + $totalJkk + $totalJkm + $totalJpPegawai + $totalJpPemberiKerja,
                    0, ',', '.'
                ),
                ''
            ]);

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export Laporan PPh 21
     */
    public function exportPph21(Request $request)
    {
        $penggajianId = $request->input('penggajian_id');
        
        $penggajian = Penggajian::findOrFail($penggajianId);
        $details = DetailPenggajian::with(['userDetail.user', 'userDetail.unitKerja'])
            ->where('penggajian_id', $penggajianId)
            ->get();

        $filename = 'laporan_pph21_' . $penggajian->bulan . '_' . $penggajian->tahun . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($details, $penggajian) {
            $file = fopen('php://output', 'w');
            
            // BOM untuk UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header
            fputcsv($file, [
                'No',
                'Nama Pegawai',
                'NIP/NIDN',
                'NPWP',
                'Unit Kerja',
                'Gaji Pokok',
                'Total Pendapatan',
                'Total Potongan',
                'Penghasilan Neto',
                'PPh 21',
                'Periode'
            ]);

            $no = 1;
            $totalGajiPokok = 0;
            $totalPendapatan = 0;
            $totalPotongan = 0;
            $totalPph21 = 0;

            foreach ($details as $detail) {
                $penghasilanNeto = $detail->total_pendapatan - $detail->total_potongan + $detail->pajak_pph21;

                $totalGajiPokok += $detail->gaji_pokok;
                $totalPendapatan += $detail->total_pendapatan;
                $totalPotongan += $detail->total_potongan;
                $totalPph21 += $detail->pajak_pph21;

                fputcsv($file, [
                    $no++,
                    $detail->userDetail->user->name ?? '-',
                    $detail->userDetail->nip ?? $detail->userDetail->nidn ?? '-',
                    $detail->userDetail->npwp ?? '-',
                    $detail->userDetail->unitKerja->nama ?? '-',
                    'Rp ' . number_format((float)$detail->gaji_pokok, 0, ',', '.'),
                    'Rp ' . number_format((float)$detail->total_pendapatan, 0, ',', '.'),
                    'Rp ' . number_format((float)$detail->total_potongan, 0, ',', '.'),
                    'Rp ' . number_format((float)$penghasilanNeto, 0, ',', '.'),
                    'Rp ' . number_format((float)$detail->pajak_pph21, 0, ',', '.'),
                    Carbon::create($penggajian->tahun, $penggajian->bulan, 1)->format('F Y')
                ]);
            }

            // Total row
            fputcsv($file, []);
            fputcsv($file, [
                '',
                'TOTAL',
                '',
                '',
                '',
                'Rp ' . number_format((float)$totalGajiPokok, 0, ',', '.'),
                'Rp ' . number_format((float)$totalPendapatan, 0, ',', '.'),
                'Rp ' . number_format((float)$totalPotongan, 0, ',', '.'),
                'Rp ' . number_format((float)$totalPendapatan - $totalPotongan + $totalPph21, 0, ',', '.'),
                'Rp ' . number_format((float)$totalPph21, 0, ',', '.'),
                ''
            ]);

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export Bank Transfer File with format selection
     */
    public function exportBankTransfer(Request $request, \App\Services\Payroll\BankTransferService $bankTransferService)
    {
        $penggajianId = $request->input('penggajian_id');
        $format = $request->input('format', 'generic'); // generic, bri, bsi, bank_riau_kepri
        
        if (!$penggajianId) {
            abort(404, 'Penggajian ID is required');
        }

        return $bankTransferService->generate($penggajianId, $format);
    }

    /**
     * Get bank account statistics for a payroll period
     */
    public function getBankAccountStats(Request $request, \App\Services\Payroll\BankTransferService $bankTransferService)
    {
        $penggajianId = $request->input('penggajian_id');
        
        if (!$penggajianId) {
            return response()->json(['error' => 'Penggajian ID is required'], 400);
        }

        $stats = $bankTransferService->getBankAccountStats($penggajianId);
        
        return response()->json($stats);
    }
}
