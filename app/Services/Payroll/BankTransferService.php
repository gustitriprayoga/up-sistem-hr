<?php

declare(strict_types=1);

namespace App\Services\Payroll;

use App\Models\Penggajian;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BankTransferService
{
    /**
     * Generate CSV for Bank Transfer
     *
     * @param string $penggajianId
     * @return StreamedResponse
     */
    public function generateCsv(string $penggajianId): StreamedResponse
    {
        $penggajian = Penggajian::with(['details.userDetail.bank'])->findOrFail($penggajianId);
        
        $periode = $penggajian->bulan . '-' . $penggajian->tahun;
        $fileName = 'bank_transfer_payroll_' . $periode . '.csv';
        
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];
        
        $callback = function () use ($penggajian, $periode) {
            $file = fopen('php://output', 'w');
            
            // Kolom header CSV generik
            fputcsv($file, [
                'No', 
                'NIK', 
                'Nama Lengkap', 
                'Nama Bank', 
                'No Rekening', 
                'Nama Rekening', 
                'Nominal', 
                'Keterangan'
            ], ';');
            
            $no = 1;
            foreach ($penggajian->details as $detail) {
                // Lewati jika belum ada nomor rekening
                $noRekening = $detail->no_rekening_tujuan ?? $detail->userDetail?->no_rekening;
                $namaRekening = $detail->userDetail?->nama_rekening ?? $detail->userDetail?->nama_lengkap;
                $namaBank = $detail->bank_tujuan ?? $detail->userDetail?->bank?->nama ?? '-';
                
                fputcsv($file, [
                    $no++,
                    $detail->userDetail?->nik ?? '-',
                    $detail->userDetail?->nama_lengkap ?? '-',
                    $namaBank,
                    $noRekening ? "'" . $noRekening : '-', // Tambah kutip agar nomor tidak terpotong (e-notation)
                    $namaRekening,
                    (int) $detail->gaji_bersih,
                    'Gaji Periode ' . $periode
                ], ';');
            }
            
            fclose($file);
        };
        
        return Response::stream($callback, 200, $headers);
    }
}
