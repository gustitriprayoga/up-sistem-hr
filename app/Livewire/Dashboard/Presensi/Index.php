<?php

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use App\Models\Presensi;
use App\Models\JadwalPegawai;
use App\Models\JadwalKerja;
use App\Models\HariLibur;
use App\Models\Pengaturan;
use App\Models\LokasiAbsensi;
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

    // Configuration (Dynamic) - Public agar ikut serialization Livewire
    public $campusLat;
    public $campusLon;
    public $radius;
    public $gracePeriod;

    // Admin flag untuk akses fitur khusus
    public $isAdmin = false;

    // Multi-location support
    public $lokasiAbsensi = [];
    public $lokasiId = null; // ID lokasi yang digunakan saat presensi

    public function mount()
    {
        $this->today = Carbon::today();
        $this->loadSettings();
        $this->checkStatus();
        $this->checkAdminRole();
    }

    private function checkAdminRole()
    {
        $user = Auth::user();
        if (!$user) {
            $this->isAdmin = false;
            return;
        }
        
        // Cek apakah user memiliki role admin atau super-admin
        // User dengan user_detail_id null biasanya adalah admin sistem
        $this->isAdmin = $user->hasRole(['admin', 'super-admin']) || $user->user_detail_id === null;
    }

    public function loadSettings()
    {
        $user = Auth::user();
        if ($user && $user->userDetail) {
            $unitKerjaId = $user->userDetail->unit_kerja_id;
            
            // Load multi-location berdasarkan unit kerja user (berlaku semua ATAU relasi unit)
            $this->lokasiAbsensi = LokasiAbsensi::aktif()->terurut()
                ->with('unitKerja')
                ->where(function ($query) use ($unitKerjaId) {
                    $query->where('berlaku_semua_unit', true)
                          ->orWhereHas('unitKerja', function ($q) use ($unitKerjaId) {
                              $q->where('unit_kerja_id', $unitKerjaId);
                          });
                })
                ->get()
                ->toArray();
        } else {
            // Jika user tidak punya detail (misal admin super), load semua
            $this->lokasiAbsensi = LokasiAbsensi::aktif()->terurut()->get()->toArray();
        }

        // Fallback ke pengaturan lama jika tidak ada lokasi aktif
        if (empty($this->lokasiAbsensi)) {
            $this->campusLat = (float) Pengaturan::getValue('campus_latitude', 0.334463);
            $this->campusLon = (float) Pengaturan::getValue('campus_longitude', 101.025305);
            $this->radius = (int) Pengaturan::getValue('campus_radius', 200);
        }

        $this->gracePeriod = (int) Pengaturan::getValue('grace_period', 15);

        // Logging untuk debugging
        \Log::info('Presensi - loadSettings dipanggil', [
            'lokasi_count' => count($this->lokasiAbsensi),
            'fallback_campusLat' => $this->campusLat ?? null,
            'fallback_campusLon' => $this->campusLon ?? null,
            'fallback_radius' => $this->radius ?? null,
            'gracePeriod' => $this->gracePeriod
        ]);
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

        // Cari shift dari penugasan PegawaiShift (Sistem Baru)
        $this->jadwal = \App\Models\PegawaiShift::with('shift')
            ->where('user_detail_id', $user->user_detail_id)
            ->where('aktif', true)
            ->where('tanggal_mulai', '<=', $this->today->toDateString())
            ->where(function($q) {
                $q->whereNull('tanggal_selesai')
                  ->orWhere('tanggal_selesai', '>=', $this->today->toDateString());
            })
            ->get()
            ->filter(fn($ps) => $ps->isActiveOnDate($this->today))
            ->first();

        // Jika tidak ada PegawaiShift, fallback ke JadwalPegawai (Sistem Lama)
        if (!$this->jadwal) {
            $this->jadwal = JadwalPegawai::with("jadwalKerja")
                ->where("user_detail_id", $user->user_detail_id)
                ->where("tanggal", $this->today->toDateString())
                ->first();
        }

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
            "latitude" => "required|numeric|between:-90,90",
            "longitude" => "required|numeric|between:-180,180",
            "foto" => "required",
        ], [
            "latitude.required" => "Koordinat GPS tidak ditemukan. Pastikan GPS aktif.",
            "latitude.numeric" => "Format koordinat latitude tidak valid.",
            "latitude.between" => "Koordinat latitude harus antara -90 sampai 90.",
            "longitude.required" => "Koordinat GPS tidak ditemukan. Pastikan GPS aktif.",
            "longitude.numeric" => "Format koordinat longitude tidak valid.",
            "longitude.between" => "Koordinat longitude harus antara -180 sampai 180.",
            "foto.required" => "Foto selfie wajib diambil menggunakan kamera."
        ]);

        // Validasi koordinat tidak boleh 0,0 (koordinat invalid/default)
        if ($this->latitude == 0 && $this->longitude == 0) {
            $this->dispatch("swal", [
                "title" => "Koordinat Tidak Valid!",
                "text" => "Koordinat GPS menunjukkan nilai default (0,0). Pastikan GPS perangkat Anda aktif dan izin lokasi diberikan.",
                "icon" => "error"
            ]);
            return;
        }

        // 1. Validasi Geofencing Multi-Location
        $lokasiValid = null;
        $distance = PHP_FLOAT_MAX;
        $jarakTerdekat = PHP_FLOAT_MAX;
        $nowTime = Carbon::now()->format('H:i:s');
        $errorJam = null;

        // Cek semua lokasi aktif yang diperbolehkan untuk user ini
        if (!empty($this->lokasiAbsensi)) {
            foreach ($this->lokasiAbsensi as $lokasi) {
                $d = $this->calculateDistance($this->latitude, $this->longitude, $lokasi['latitude'], $lokasi['longitude']);

                if ($d <= $lokasi['radius']) {
                    // Validasi Jam Operasional
                    $jamBuka = $lokasi['jam_buka'];
                    $jamTutup = $lokasi['jam_tutup'];
                    
                    if (($jamBuka && $nowTime < $jamBuka) || ($jamTutup && $nowTime > $jamTutup)) {
                        $errorJam = "Lokasi " . $lokasi['nama'] . " hanya melayani absensi dari jam " . ($jamBuka ? Carbon::parse($jamBuka)->format('H:i') : '-') . " sampai " . ($jamTutup ? Carbon::parse($jamTutup)->format('H:i') : '-');
                    } else {
                        // Jika jam valid dan dalam radius, jadikan lokasi terpilih (ambil yang terdekat jika ada multiple)
                        if ($d < $distance) {
                            $lokasiValid = $lokasi;
                            $distance = $d;
                            $errorJam = null; // Clear jam error jika menemukan lokasi valid
                        }
                    }
                }

                if ($d < $jarakTerdekat) {
                    $jarakTerdekat = $d;
                }
            }
        } else {
            // Fallback ke pengaturan lama
            $distance = $this->calculateDistance($this->latitude, $this->longitude, $this->campusLat, $this->campusLon);
            if ($distance <= $this->radius) {
                $lokasiValid = [
                    'id' => null,
                    'nama' => 'Kampus Utama',
                    'radius' => $this->radius
                ];
            }
            $jarakTerdekat = $distance;
        }

        if (!$lokasiValid) {
            // Jika ada error jam, tampilkan error jam
            if ($errorJam) {
                $this->dispatch("swal", [
                    "title" => "Di Luar Jam Operasional!",
                    "text" => $errorJam,
                    "icon" => "warning"
                ]);
                return;
            }

            // Jika tidak, tampilkan error di luar radius
            $lokasiTerdekat = null;
            $minJarak = PHP_FLOAT_MAX;
            foreach ($this->lokasiAbsensi as $lok) {
                $d = $this->calculateDistance($this->latitude, $this->longitude, $lok['latitude'], $lok['longitude']);
                if ($d < $minJarak) {
                    $minJarak = $d;
                    $lokasiTerdekat = $lok;
                }
            }

            $errorMsg = 'Anda berada ' . round($jarakTerdekat) . ' meter dari lokasi terdekat';
            if ($lokasiTerdekat) {
                $errorMsg .= ' (' . $lokasiTerdekat['nama'] . ', radius ' . $lokasiTerdekat['radius'] . 'm)';
            }

            $this->dispatch("swal", [
                "title" => "Di Luar Jangkauan!",
                "text" => $errorMsg,
                "icon" => "error"
            ]);
            return;
        }

        // Set lokasi ID untuk disimpan ke presensi
        $this->lokasiId = $lokasiValid['id'];

        \Log::info('Presensi - Geofencing Valid', [
            'user_id' => Auth::id(),
            'lokasi' => $lokasiValid['nama'],
            'distance' => round($distance, 2)
        ]);

        $user = Auth::user();
        $now = Carbon::now();
        $terlambat = 0;
        $status = "hadir";

        // 2. Hitung Keterlambatan jika ada jadwal
        if ($this->jadwal) {
            $hours = null;

            if (isset($this->jadwal->shift)) {
                // Dari sistem baru (PegawaiShift -> Shift dengan config_harian)
                $hours = $this->jadwal->shift->getHoursForDate($now);
                $toleransi = $this->jadwal->shift->toleransi_terlambat ?? $this->gracePeriod;
            } elseif (isset($this->jadwal->jadwalKerja)) {
                // Dari sistem lama (JadwalPegawai -> JadwalKerja)
                $hours = [
                    'masuk' => $this->jadwal->jadwalKerja->jam_masuk,
                    'keluar' => $this->jadwal->jadwalKerja->jam_keluar
                ];
                $toleransi = $this->jadwal->jadwalKerja->toleransi_terlambat ?? $this->gracePeriod;
            }

            if ($hours && isset($hours['masuk'])) {
                $jamMasuk = Carbon::createFromFormat('H:i:s', $hours['masuk']);
                $jamMasuk->setDate($now->year, $now->month, $now->day);
                
                $batasToleransi = (clone $jamMasuk)->addMinutes($toleransi);

                if ($now->greaterThan($batasToleransi)) {
                    $terlambat = $now->diffInMinutes($jamMasuk);
                    $status = "terlambat";
                }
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
            "lokasi_id" => $this->lokasiId, // Multi-location support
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
            "latitude" => "required|numeric|between:-90,90",
            "longitude" => "required|numeric|between:-180,180",
        ], [
            "latitude.required" => "Koordinat GPS tidak ditemukan. Pastikan GPS aktif.",
            "longitude.required" => "Koordinat GPS tidak ditemukan. Pastikan GPS aktif.",
        ]);

        if (!$this->presensi) {
            return;
        }

        // Validasi Geofencing Multi-Location untuk Clock Out
        $lokasiValid = null;
        $distance = PHP_FLOAT_MAX;
        $jarakTerdekat = PHP_FLOAT_MAX;
        $nowTime = Carbon::now()->format('H:i:s');
        $errorJam = null;

        if (!empty($this->lokasiAbsensi)) {
            foreach ($this->lokasiAbsensi as $lokasi) {
                $d = $this->calculateDistance($this->latitude, $this->longitude, $lokasi['latitude'], $lokasi['longitude']);
                
                if ($d <= $lokasi['radius']) {
                    // Validasi Jam Operasional
                    $jamBuka = $lokasi['jam_buka'];
                    $jamTutup = $lokasi['jam_tutup'];
                    
                    if (($jamBuka && $nowTime < $jamBuka) || ($jamTutup && $nowTime > $jamTutup)) {
                        $errorJam = "Lokasi " . $lokasi['nama'] . " hanya melayani absensi dari jam " . ($jamBuka ? Carbon::parse($jamBuka)->format('H:i') : '-') . " sampai " . ($jamTutup ? Carbon::parse($jamTutup)->format('H:i') : '-');
                    } else {
                        // Jika jam valid dan dalam radius, jadikan lokasi terpilih
                        if ($d < $distance) {
                            $lokasiValid = $lokasi;
                            $distance = $d;
                            $errorJam = null;
                        }
                    }
                }

                if ($d < $jarakTerdekat) {
                    $jarakTerdekat = $d;
                }
            }
        } else {
            // Fallback ke pengaturan lama
            if (isset($this->campusLat) && isset($this->campusLon)) {
                $distance = $this->calculateDistance($this->latitude, $this->longitude, $this->campusLat, $this->campusLon);
                if ($distance <= $this->radius) {
                    $lokasiValid = ['id' => null, 'nama' => 'Kampus Utama'];
                }
                $jarakTerdekat = $distance;
            }
        }

        if (!$lokasiValid) {
            if ($errorJam) {
                $this->dispatch("swal", [
                    "title" => "Di Luar Jam Operasional!",
                    "text" => $errorJam,
                    "icon" => "warning"
                ]);
                return;
            }

            $this->dispatch("swal", [
                "title" => "Di Luar Jangkauan!",
                "text" => "Anda berada " . round($jarakTerdekat) . " meter dari lokasi terdekat. Harap berada di dalam radius lokasi yang diperbolehkan.",
                "icon" => "error"
            ]);
            return;
        }

        $now = Carbon::now();

        $this->presensi->update([
            "jam_keluar" => $now->toTimeString(),
            "latitude_keluar" => $this->latitude,
            "longitude_keluar" => $this->longitude,
            "lokasi_id" => $lokasiValid['id'] ?? $this->presensi->lokasi_id, // Update lokasi jika berbeda
        ]);

        \Log::info('Presensi - Clock Out berhasil', [
            'user_id' => Auth::id(),
            'lokasi' => $lokasiValid['nama'] ?? 'Unknown',
            'distance' => round($distance, 2)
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