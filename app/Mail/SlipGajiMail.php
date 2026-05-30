<?php

namespace App\Mail;

use App\Models\DetailPenggajian;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class SlipGajiMail extends Mailable
{
    use Queueable, SerializesModels;

    public DetailPenggajian $detail;
    public string $periodeName;

    public function __construct(DetailPenggajian $detail)
    {
        $this->detail = $detail;

        $bulanNama = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $bulan = sprintf('%02d', $detail->penggajian->bulan);
        $this->periodeName = ($bulanNama[$bulan] ?? $bulan) . ' ' . $detail->penggajian->tahun;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Slip Gaji Anda — Periode ' . $this->periodeName,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.slip-gaji',
        );
    }

    /**
     * Lampirkan PDF slip gaji.
     */
    public function attachments(): array
    {
        // Pastikan PDF sudah di-generate
        if (!$this->detail->pdf_path || !Storage::disk('public')->exists($this->detail->pdf_path)) {
            // Generate on-the-fly jika belum ada
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.slip-gaji', ['detail' => $this->detail])
                ->setPaper('a4', 'portrait');

            $dir = 'slip-gaji/' . $this->detail->penggajian->tahun . '/' . sprintf('%02d', $this->detail->penggajian->bulan) . '/';
            $fileName = $dir . 'Slip_Gaji_' . \Illuminate\Support\Str::slug($this->detail->userDetail->nama_lengkap) . '_' . \Illuminate\Support\Str::random(8) . '.pdf';

            Storage::disk('public')->put($fileName, $pdf->output());
            $this->detail->update(['pdf_path' => $fileName]);
        }

        $filePath = Storage::disk('public')->path($this->detail->pdf_path);

        return [
            Attachment::fromPath($filePath)
                ->as('Slip_Gaji_' . $this->periodeName . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
