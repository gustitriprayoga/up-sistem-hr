<?php

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use App\Models\Presensi;
use App\Models\JadwalPegawai;
use App\Models\JadwalKerja;
use App\Models\HariLibur;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

class Index extends Component
{
    use WithFileUploads;

    public $today;
    public $presensi;
    public $jadwal;
    public $isLibur = false;
    public $namaLibur = "";

    public $latitude;
    public $longitude;
    public $foto;

    public function mount()
    {
        $this->today = Carbon::today();
        $this->checkStatus();
    }

    public function checkStatus()
    {
        $user = Auth::user();
        if (!$user->user_detail_id) {
            return;
        }

        $libur = HariLibur::where("tanggal", $this->today->toDateString())->first();
        if ($libur) {
            $this->isLibur = true;
            $this->namaLibur = $libur->nama;
        }

        $this->jadwal = JadwalPegawai::with("jadwalKerja")
            ->where("user_detail_id", $user->user_detail_id)
            ->where("tanggal", $this->today->toDateString())
            ->first();

        $this->presensi = Presensi::where("user_detail_id", $user->user_detail_id)
            ->where("tanggal", $this->today->toDateString())
            ->first();
    }

    public function clockIn()
    {
        $this->validate([
            "latitude" => "required",
            "longitude" => "required",
            "foto" => "required",
        ], [
            "foto.required" => "Foto selfie wajib diambil menggunakan kamera."
        ]);

        $user = Auth::user();

        $fotoPath = null;
        if ($this->foto && !is_string($this->foto)) {
            $fotoPath = $this->foto->store("presensi/" . Carbon::now()->format("Y-m"), "public");
        }

        $now = Carbon::now();

        Presensi::create([
            "user_detail_id" => $user->user_detail_id,
            "tanggal" => $now->toDateString(),
            "jam_masuk" => $now->toTimeString(),
            "latitude_masuk" => $this->latitude,
            "longitude_masuk" => $this->longitude,
            "foto_masuk" => $fotoPath,
            "metode" => "mobile",
            "status" => "hadir",
        ]);

        $this->dispatch("swal", [
            "title" => "Berhasil!",
            "text" => "Berhasil melakukan absensi masuk.",
            "icon" => "success"
        ]);

        $this->foto = null;
        $this->checkStatus();
    }

    public function clockOut()
    {
        $this->validate([
            "latitude" => "required",
            "longitude" => "required",
        ]);

        if (!$this->presensi) {
            return;
        }

        $now = Carbon::now();

        $this->presensi->update([
            "jam_keluar" => $now->toTimeString(),
            "latitude_keluar" => $this->latitude,
            "longitude_keluar" => $this->longitude,
        ]);

        $this->dispatch("swal", [
            "title" => "Berhasil!",
            "text" => "Berhasil melakukan absensi pulang.",
            "icon" => "success"
        ]);

        $this->checkStatus();
    }

    #[Layout("layouts.dashboard")]
    public function render()
    {
        return view("livewire.dashboard.presensi.index");
    }
}