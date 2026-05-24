<?php

namespace App\Jobs;

use App\Models\DetailPenggajian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GenerateSlipGajiJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $detailId;

    /**
     * Create a new job instance.
     */
    public function __construct($detailId)
    {
        $this->detailId = $detailId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $detail = DetailPenggajian::with(['penggajian', 'userDetail.user', 'userDetail.unitKerja', 'items'])
            ->findOrFail($this->detailId);

        // Render PDF
        $pdf = Pdf::loadView('pdf.slip-gaji', compact('detail'))
            ->setPaper('a4', 'portrait');

        $fileName = 'slip-gaji/' . $detail->penggajian->tahun . '/' . sprintf('%02d', $detail->penggajian->bulan) . '/';
        $fileName .= 'Slip_Gaji_' . Str::slug($detail->userDetail->nama_lengkap) . '_' . Str::random(8) . '.pdf';

        // Simpan ke Storage
        Storage::disk('public')->put($fileName, $pdf->output());

        // Update path di database
        $detail->update([
            'pdf_path' => $fileName
        ]);
    }
}
