<?php

declare(strict_types=1);

namespace App\Services\Payroll;

use App\Models\Penggajian;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BankTransferService
{
    /**
     * Generate transfer file based on bank format
     *
     * @param string $penggajianId
     * @param string $format (generic, bri, bsi, bank_riau_kepri)
     * @return StreamedResponse
     */
    public function generate(string $penggajianId, string $format = 'generic'): StreamedResponse
    {
        return match($format) {
            'bri' => $this->generateBRIFormat($penggajianId),
            'bsi' => $this->generateBSIFormat($penggajianId),
            'bank_riau_kepri' => $this->generateBankRiauKepriFormat($penggajianId),
            default => $this->generateGenericCSV($penggajianId),
        };
    }

    /**
     * Generate Generic CSV (Legacy method for backward compatibility)
     */
    public function generateCsv(string $penggajianId): StreamedResponse
    {
        return $this->generateGenericCSV($penggajianId);
    }

    /**
     * Generate Generic CSV Format
     */
    protected function generateGenericCSV(string $penggajianId): StreamedResponse
    {
        $penggajian = Penggajian::with(['details.userDetail.bank'])->findOrFail($penggajianId);
        
        $periode = sprintf('%02d', $penggajian->bulan) . '-' . $penggajian->tahun;
        $fileName = 'transfer_bank_generic_' . $periode . '.csv';
        
        $headers = $this->getCsvHeaders($fileName);
        
        $callback = function () use ($penggajian, $periode) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
            
            fputcsv($file, [
                'No', 'NIK', 'Nama Lengkap', 'Nama Bank', 
                'No Rekening', 'Nama Rekening', 'Nominal', 'Keterangan'
            ]);
            
            $no = 1;
            foreach ($penggajian->details as $detail) {
                $noRekening = $detail->no_rekening_tujuan ?? $detail->userDetail?->no_rekening;
                if (!$noRekening) continue; // Skip jika tidak ada rekening
                
                $namaRekening = $detail->userDetail?->nama_rekening ?? $detail->userDetail?->nama_lengkap;
                $namaBank = $detail->bank_tujuan ?? $detail->userDetail?->bank?->nama ?? '-';
                
                fputcsv($file, [
                    $no++,
                    $detail->userDetail?->nik ?? '-',
                    $detail->userDetail?->nama_lengkap ?? '-',
                    $namaBank,
                    "'" . $noRekening,
                    $namaRekening,
                    (int) $detail->gaji_bersih,
                    'Gaji ' . $periode
                ]);
            }
            
            fclose($file);
        };
        
        return Response::stream($callback, 200, $headers);
    }

    /**
     * Generate BRI HOST-TO-HOST Format
     * Format: Fixed-width text file
     */
    protected function generateBRIFormat(string $penggajianId): StreamedResponse
    {
        $penggajian = Penggajian::with(['details.userDetail.bank'])->findOrFail($penggajianId);
        
        $periode = sprintf('%02d', $penggajian->bulan) . '-' . $penggajian->tahun;
        $fileName = 'transfer_bri_' . $periode . '.txt';
        
        $headers = [
            "Content-type" => "text/plain",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];
        
        $callback = function () use ($penggajian) {
            $file = fopen('php://output', 'w');
            
            $batchNo = Carbon::now()->format('YmdHis');
            
            foreach ($penggajian->details as $detail) {
                $noRekening = $detail->no_rekening_tujuan ?? $detail->userDetail?->no_rekening;
                if (!$noRekening) continue;
                
                $namaRekening = $detail->userDetail?->nama_rekening ?? $detail->userDetail?->nama_lengkap;
                $nominal = (int) $detail->gaji_bersih;
                
                // Format BRI: No.Rek(15)|Nama(50)|Nominal(15)|Keterangan(30)
                $line = sprintf(
                    "%-15s|%-50s|%015d|%-30s\n",
                    substr($noRekening, 0, 15),
                    substr($namaRekening, 0, 50),
                    $nominal,
                    'GAJI ' . $penggajian->bulan . '/' . $penggajian->tahun
                );
                
                fwrite($file, $line);
            }
            
            fclose($file);
        };
        
        return Response::stream($callback, 200, $headers);
    }

    /**
     * Generate BSI (Bank Syariah Indonesia) Format
     * Format: CSV with specific columns
     */
    protected function generateBSIFormat(string $penggajianId): StreamedResponse
    {
        $penggajian = Penggajian::with(['details.userDetail.bank'])->findOrFail($penggajianId);
        
        $periode = sprintf('%02d', $penggajian->bulan) . '-' . $penggajian->tahun;
        $fileName = 'transfer_bsi_' . $periode . '.csv';
        
        $headers = $this->getCsvHeaders($fileName);
        
        $callback = function () use ($penggajian, $periode) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
            
            // Header BSI Format
            fputcsv($file, [
                'NO', 'NO_REKENING', 'NAMA_PENERIMA', 'NOMINAL', 
                'KODE_BANK', 'BERITA', 'EMAIL'
            ]);
            
            $no = 1;
            foreach ($penggajian->details as $detail) {
                $noRekening = $detail->no_rekening_tujuan ?? $detail->userDetail?->no_rekening;
                if (!$noRekening) continue;
                
                $namaRekening = $detail->userDetail?->nama_rekening ?? $detail->userDetail?->nama_lengkap;
                $email = $detail->userDetail?->email ?? '';
                
                fputcsv($file, [
                    $no++,
                    $noRekening,
                    strtoupper($namaRekening),
                    (int) $detail->gaji_bersih,
                    '451', // Kode Bank BSI
                    'GAJI PERIODE ' . strtoupper($periode),
                    $email
                ]);
            }
            
            fclose($file);
        };
        
        return Response::stream($callback, 200, $headers);
    }

    /**
     * Generate Bank Riau Kepri Format
     * Format: CSV format khusus Bank Riau Kepri
     */
    protected function generateBankRiauKepriFormat(string $penggajianId): StreamedResponse
    {
        $penggajian = Penggajian::with(['details.userDetail.bank'])->findOrFail($penggajianId);
        
        $periode = sprintf('%02d', $penggajian->bulan) . '-' . $penggajian->tahun;
        $fileName = 'transfer_bank_riau_kepri_' . $periode . '.csv';
        
        $headers = $this->getCsvHeaders($fileName);
        
        $callback = function () use ($penggajian, $periode) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
            
            // Header Bank Riau Kepri
            fputcsv($file, [
                'Nomor Urut', 'No Rekening', 'Nama Penerima', 
                'Jumlah Transfer', 'Berita Transfer', 'Kode Bank'
            ]);
            
            $no = 1;
            foreach ($penggajian->details as $detail) {
                $noRekening = $detail->no_rekening_tujuan ?? $detail->userDetail?->no_rekening;
                if (!$noRekening) continue;
                
                $namaRekening = $detail->userDetail?->nama_rekening ?? $detail->userDetail?->nama_lengkap;
                
                fputcsv($file, [
                    $no++,
                    $noRekening,
                    strtoupper($namaRekening),
                    number_format($detail->gaji_bersih, 2, '.', ''),
                    'GAJI ' . strtoupper($periode),
                    '119' // Kode Bank Riau Kepri
                ]);
            }
            
            fclose($file);
        };
        
        return Response::stream($callback, 200, $headers);
    }

    /**
     * Validate bank account number format
     */
    public function validateAccountNumber(string $bankCode, string $accountNumber): bool
    {
        // Remove spaces and special characters
        $cleaned = preg_replace('/[^0-9]/', '', $accountNumber);
        
        return match($bankCode) {
            'BRI' => strlen($cleaned) >= 10 && strlen($cleaned) <= 15,
            'BSI' => strlen($cleaned) >= 10 && strlen($cleaned) <= 16,
            'BNI' => strlen($cleaned) == 10,
            'MANDIRI' => strlen($cleaned) == 13,
            'BCA' => strlen($cleaned) == 10,
            'BANK_RIAU_KEPRI' => strlen($cleaned) >= 10 && strlen($cleaned) <= 14,
            default => strlen($cleaned) >= 10 && strlen($cleaned) <= 20,
        };
    }

    /**
     * Get statistics for bank accounts
     */
    public function getBankAccountStats(string $penggajianId): array
    {
        $penggajian = Penggajian::with(['details.userDetail.bank'])->findOrFail($penggajianId);
        
        $total = $penggajian->details->count();
        $withAccount = 0;
        $withoutAccount = 0;
        $bankBreakdown = [];
        
        foreach ($penggajian->details as $detail) {
            $noRekening = $detail->no_rekening_tujuan ?? $detail->userDetail?->no_rekening;
            $bankName = $detail->bank_tujuan ?? $detail->userDetail?->bank?->nama ?? 'Unknown';
            
            if ($noRekening) {
                $withAccount++;
                $bankBreakdown[$bankName] = ($bankBreakdown[$bankName] ?? 0) + 1;
            } else {
                $withoutAccount++;
            }
        }
        
        return [
            'total' => $total,
            'with_account' => $withAccount,
            'without_account' => $withoutAccount,
            'completion_percentage' => $total > 0 ? round(($withAccount / $total) * 100, 2) : 0,
            'bank_breakdown' => $bankBreakdown
        ];
    }

    /**
     * Get CSV headers
     */
    protected function getCsvHeaders(string $fileName): array
    {
        return [
            "Content-Type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=\"$fileName\"",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];
    }
}
