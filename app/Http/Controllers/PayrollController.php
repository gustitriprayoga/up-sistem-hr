<?php

namespace App\Http\Controllers;

use App\Models\DetailPenggajian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PayrollController extends Controller
{
    /**
     * Download payslip as PDF.
     */
    public function downloadSlip($id)
    {
        $detail = DetailPenggajian::with(['penggajian', 'userDetail.user', 'userDetail.unitKerja', 'items'])
            ->findOrFail($id);

        // Jika file sudah pernah dibuat dan ada di storage, langsung unduh (menghemat CPU)
        if ($detail->pdf_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($detail->pdf_path)) {
            return \Illuminate\Support\Facades\Storage::disk('public')->download($detail->pdf_path);
        }

        // Jika belum ada, buat secara sinkron (langsung)
        $pdf = Pdf::loadView('pdf.slip-gaji', compact('detail'))
            ->setPaper('a4', 'portrait');

        $directory = 'slip-gaji/' . $detail->penggajian->tahun . '/' . sprintf('%02d', $detail->penggajian->bulan) . '/';
        $fileName = $directory . 'Slip_Gaji_' . Str::slug($detail->userDetail->nama_lengkap) . '_' . Str::random(8) . '.pdf';

        // Simpan ke storage untuk cache di masa mendatang
        \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $pdf->output());

        // Update path ke database
        $detail->update([
            'pdf_path' => $fileName
        ]);

        return \Illuminate\Support\Facades\Storage::disk('public')->download($fileName);
    }

    /**
     * Stream payslip inside browser (inline).
     */
    public function streamSlip($id)
    {
        $detail = DetailPenggajian::with(['penggajian', 'userDetail.user', 'userDetail.unitKerja', 'items'])
            ->findOrFail($id);

        // Jika file sudah pernah dibuat dan ada di storage, langsung stream (inline)
        if ($detail->pdf_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($detail->pdf_path)) {
            $filePath = \Illuminate\Support\Facades\Storage::disk('public')->path($detail->pdf_path);
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="Slip_Gaji.pdf"'
            ]);
        }

        // Jika belum ada, buat secara sinkron (langsung)
        $pdf = Pdf::loadView('pdf.slip-gaji', compact('detail'))
            ->setPaper('a4', 'portrait');

        $directory = 'slip-gaji/' . $detail->penggajian->tahun . '/' . sprintf('%02d', $detail->penggajian->bulan) . '/';
        $fileName = $directory . 'Slip_Gaji_' . Str::slug($detail->userDetail->nama_lengkap) . '_' . Str::random(8) . '.pdf';

        // Simpan ke storage untuk cache di masa mendatang
        \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $pdf->output());

        // Update path ke database
        $detail->update([
            'pdf_path' => $fileName
        ]);

        $filePath = \Illuminate\Support\Facades\Storage::disk('public')->path($fileName);
        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Slip_Gaji.pdf"'
        ]);
    }
}
