<?php

namespace App\Jobs;

use App\Mail\SlipGajiMail;
use App\Models\DetailPenggajian;
use App\Models\Penggajian;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendSlipGajiEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;

    protected string $penggajianId;
    protected ?string $detailId;

    /**
     * @param string $penggajianId  ID periode penggajian
     * @param string|null $detailId Jika null → kirim ke SEMUA pegawai. Jika diisi → kirim ke satu pegawai.
     */
    public function __construct(string $penggajianId, ?string $detailId = null)
    {
        $this->penggajianId = $penggajianId;
        $this->detailId = $detailId;
    }

    public function handle(): void
    {
        if ($this->detailId) {
            // Kirim ke satu pegawai
            $this->sendToSingle($this->detailId);
        } else {
            // Kirim ke semua pegawai di periode ini
            $details = DetailPenggajian::where('penggajian_id', $this->penggajianId)->get();
            foreach ($details as $detail) {
                $this->sendToSingle($detail->id);
            }
        }
    }

    private function sendToSingle(string $detailId): void
    {
        try {
            $detail = DetailPenggajian::with([
                'penggajian',
                'userDetail.user',
                'userDetail.unitKerja',
                'items'
            ])->findOrFail($detailId);

            $email = $detail->userDetail->user->email ?? null;

            if (!$email) {
                Log::warning("SendSlipGajiEmailJob: Pegawai {$detail->userDetail->nama_lengkap} tidak punya email.");
                return;
            }

            Mail::to($email)->send(new SlipGajiMail($detail));

            Log::info("SendSlipGajiEmailJob: Slip gaji berhasil dikirim ke {$email}");
        } catch (\Exception $e) {
            Log::error("SendSlipGajiEmailJob: Gagal kirim ke detailId={$detailId} — " . $e->getMessage());
            throw $e; // Re-throw agar job retry
        }
    }
}
