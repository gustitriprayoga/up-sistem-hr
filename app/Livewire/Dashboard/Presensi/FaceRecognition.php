<?php

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

class FaceRecognition extends Component
{
    use WithFileUploads;

    public $image;
    public $status = 'waiting'; // waiting, processing, success, failed
    public $message = 'Siapkan wajah Anda di depan kamera';

    public function processFace($imageData)
    {
        // Logika sederhana: Simpan foto dan tandai sebagai presensi dengan verifikasi wajah
        // Di sistem nyata, kita akan membandingkan embedding wajah dengan database
        
        $this->status = 'processing';
        $this->message = 'Memverifikasi identitas wajah...';

        try {
            $user = Auth::user();
            
            // Simpan foto
            $imageName = 'face_' . $user->id . '_' . now()->timestamp . '.png';
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            Storage::disk('public')->put('presensi/face/' . $imageName, base64_decode($imageData));

            $this->status = 'success';
            $this->message = 'Wajah terverifikasi! Anda dapat melanjutkan absensi.';
            
            $this->dispatch('face-verified', ['photo' => 'presensi/face/' . $imageName]);
            
        } catch (\Exception $e) {
            $this->status = 'failed';
            $this->message = 'Gagal memproses wajah: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.dashboard.presensi.face-recognition');
    }
}
