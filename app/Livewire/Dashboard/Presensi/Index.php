<?php

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use App\Models\Presensi;
use App\Models\JadwalPegawai;
use App\Models\JadwalKerja;
use App\Models\HariLibur;
use App\Models\Pengaturan;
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

    // Configuration (Dynamic)
    protected $campusLat;
    protected $campusLon;
    protected $radius;
    protected $gracePeriod;

    public function mount()
    {
        $this->today = Carbon::today();
        $this->loadSettings();
        $this->checkStatus();
    }

    public function loadSettings()
    {
        $this->campusLat = (float) Pengaturan::getValue('campus_latitude', 0.334463);
        $this->campusLon = (float) Pengaturan::getValue('campus_longitude', 101.025305);
        $this->radius = (int) Pengaturan::getValue('campus_radius', 100);
        $this->gracePeriod = (int) Pengaturan::getValue('grace_period', 15);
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

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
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

        // 1. Validasi Geofencing
        $distance = $this->calculateDistance($this->latitude, $this->longitude, $this->campusLat, $this->campusLon);
        
        if ($distance > $this->radius) {
            $this->dispatch("swal", [
                "title" => "Di Luar Jangkauan!",
                "text" => "Anda berada " . round($distance) . "m dari kampus. Maksimal radius adalah " . $this->radius . "m.",
                "icon" => "error"
            ]);
            return;
        }

        $user = Auth::user();
        $now = Carbon::now();
        $terlambat = 0;
        $status = "hadir";

        // 2. Hitung Keterlambatan jika ada jadwal
        if ($this->jadwal && $this->jadwal->jadwalKerja) {
            $jamMasuk = Carbon::createFromFormat('H:i:s', $this->jadwal->jadwalKerja->jam_masuk);
            $jamMasuk->setDate($now->year, $now->month, $now->day);
            
            // Tambahkan grace period ke jam masuk untuk penentuan status
            $batasToleransi = (clone $jamMasuk)->addMinutes($this->gracePeriod);

            if ($now->greaterThan($batasToleransi)) {
                $terlambat = $now->diffInMinutes($jamMasuk);
                $status = "terlambat";
            }
        }

        $fotoPath = null;
        if ($this->foto && !is_string($this->foto)) {
            $fotoPath = $this->foto->store("presensi/" . $now->format("Y-m"), "public");
        }

        Presensi::create([
            "user_detail_id" => $user->user_detail_id,
            "tanggal" => $now->toDateString(),
            "jam_masuk" => $now->toTimeString(),
            "latitude_masuk" => $this->latitude,
            "longitude_masuk" => $this->longitude,
            "foto_masuk" => $fotoPath,
            "metode" => "mobile",
            "status" => $status,
            "terlambat" => $terlambat,
        ]);

        $this->dispatch("swal", [
            "title" => $status == 'terlambat' ? "Terlambat!" : "Berhasil!",
            "text" => $status == 'terlambat' 
                ? "Presensi masuk direkam dengan keterlambatan $terlambat menit." 
                : "Berhasil melakukan absensi masuk tepat waktu.",
            "icon" => $status == 'terlambat' ? "warning" : "success"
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