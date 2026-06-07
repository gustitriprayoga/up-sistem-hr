<?php

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use App\Models\Presensi;
use App\Models\JadwalPegawai;
use App\Models\PegawaiShift;
use App\Models\JadwalKerja;
use App\Models\HariLibur;
use App\Models\Pengaturan;
use App\Models\LokasiAbsensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

#[Layout('layouts.dashboard')]
class FacePresensi extends Component
{
    use WithFileUploads;

    public $today;
    public $presensi;
    public $jadwal;
    public $isLibur = false;
    public $namaLibur = "";

    public $latitude;
    public $longitude;
    public $fotoCapture; // Base64 dari capture kamera

    // Configuration
    public $campusLat;
    public $campusLon;
    public $radius;
    public $gracePeriod;
    public $faceVerificationThreshold;

    // Admin flag
    public $isAdmin = false;

    // Multi-location support
    public $lokasiAbsensi = [];
    public $lokasiId = null;

    // Face enrollment status
    public $isEnrolled = false;
    public $enrollmentMessage = '';

    // Face verification (matching) state
    public $faceVerified = false;
    public $enrolledPhotoUrls = [];

    public function mount()
    {
        $this->today = Carbon::today();
        $this->loadSettings();
        $this->checkEnrollmentStatus();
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

        $this->isAdmin = $user->hasRole(['admin', 'super-admin']) || $user->user_detail_id === null;
    }

    private function checkEnrollmentStatus()
    {
        $user = Auth::user();
        if (!$user || !$user->userDetail) {
            $this->isEnrolled = false;
            $this->enrollmentMessage = 'Profil pengguna tidak ditemukan.';
            return;
        }

        $detail = $user->userDetail;
        
        // Check if face is enrolled
        if ($detail->face_enrollment_photos > 0 && $detail->face_enrolled_at !== null) {
            $this->isEnrolled = true;
            $this->enrollmentMessage = 'Wajah terdaftar. Siap untuk presensi.';
            $this->loadEnrolledPhotoUrls($detail);
        } else {
            $this->isEnrolled = false;
            $this->enrollmentMessage = 'Silakan daftarkan wajah Anda terlebih dahulu di menu Profil → Pengenalan Wajah.';
        }
    }

    /**
     * Load enrollment reference photo URLs for client-side face matching.
     * Photos are stored as faces/{user_id}/enrollment_{angle}_{timestamp}.jpg
     */
    private function loadEnrolledPhotoUrls($detail)
    {
        $dir = 'faces/' . $detail->id;
        $urls = [];

        if (Storage::disk('public')->exists($dir)) {
            foreach (Storage::disk('public')->files($dir) as $path) {
                if (str_contains($path, 'enrollment_')) {
                    // Gunakan URL relatif agar resolve ke origin halaman saat ini
                    // (menghindari masalah APP_URL=localhost vs server 127.0.0.1:8000)
                    $urls[] = '/storage/' . ltrim($path, '/');
                }
            }
        }

        $this->enrolledPhotoUrls = $urls;
    }

    /**
     * Called from JavaScript after client-side face matching succeeds.
     */
    public function markFaceVerified()
    {
        $this->faceVerified = true;
        \Log::info('FacePresensi - Wajah berhasil diverifikasi (client-side match)', [
            'user_id' => Auth::id()
        ]);
    }

    /**
     * Reset verification state (e.g., when retaking photo).
     */
    public function resetFaceVerification()
    {
        $this->faceVerified = false;
        $this->fotoCapture = null;
    }

    public function loadSettings()
    {
        $user = Auth::user();
        if ($user && $user->userDetail) {
            $unitKerjaId = $user->userDetail->unit_kerja_id;

            // Load multi-location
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
            $this->lokasiAbsensi = LokasiAbsensi::aktif()->terurut()->get()->toArray();
        }

        // Fallback ke pengaturan lama
        if (empty($this->lokasiAbsensi)) {
            $this->campusLat = (float) Pengaturan::getValue('campus_latitude', 0.334463);
            $this->campusLon = (float) Pengaturan::getValue('campus_longitude', 101.025305);
            $this->radius = (int) Pengaturan::getValue('campus_radius', 200);
        }

        $this->gracePeriod = (int) Pengaturan::getValue('grace_period', 15);
        $this->faceVerificationThreshold = (float) Pengaturan::getValue('face_verification_threshold', 0.6);

        \Log::info('FacePresensi - loadSettings dipanggil', [
            'lokasi_count' => count($this->lokasiAbsensi),
            'fallback_campusLat' => $this->campusLat ?? null,
            'fallback_campusLon' => $this->campusLon ?? null,
            'fallback_radius' => $this->radius ?? null,
            'gracePeriod' => $this->gracePeriod,
            'faceVerificationThreshold' => $this->faceVerificationThreshold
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
        $this->jadwal = PegawaiShift::with('shift')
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

        // Fallback ke JadwalPegawai (Sistem Lama)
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

    /**
     * Verify captured face against enrolled photos
     * Returns confidence score (0-1)
     */
    public function verifyFace($capturedImageBase64)
    {
        // Untuk MVP, kita akan melakukan verifikasi sederhana:
        // 1. Simpan captured image sementara
        // 2. Return true jika ada face enrolled (client-side akan handle detail verification)
        // 3. Nanti bisa di-upgrade ke face-api.js atau server-side OpenCV
        
        $user = Auth::user();
        if (!$user || !$user->userDetail) {
            return false;
        }

        $detail = $user->userDetail;
        
        // Check enrollment status
        if ($detail->face_enrollment_photos <= 0 || !$detail->face_enrolled_at) {
            return false;
        }

        // Untuk MVP: jika sudah enrolled, anggap verifikasi berhasil
        // Client-side akan handle actual face comparison dengan face-api.js
        return true;
    }

    public function clockIn()
    {
        // Validasi enrollment
        if (!$this->isEnrolled) {
            $this->dispatch("swal", [
                "title" => "Wajah Belum Terdaftar!",
                "text" => "Silakan daftarkan wajah Anda terlebih dahulu di menu Profil.",
                "icon" => "error",
                "confirmButtonColor" => "#4f46e5"
            ]);
            return;
        }

        // Validasi wajah harus cocok dengan data enrollment
        if (!$this->faceVerified) {
            $this->dispatch("swal", [
                "title" => "Wajah Belum Diverifikasi!",
                "text" => "Wajah Anda harus dicocokkan terlebih dahulu. Klik 'Verifikasi Wajah' dan pastikan wajah cocok dengan data terdaftar.",
                "icon" => "error",
                "confirmButtonColor" => "#4f46e5"
            ]);
            return;
        }

        $this->validate([
            "latitude" => "required|numeric|between:-90,90",
            "longitude" => "required|numeric|between:-180,180",
            "fotoCapture" => "required",
        ], [
            "latitude.required" => "Koordinat GPS tidak ditemukan. Pastikan GPS aktif.",
            "latitude.numeric" => "Format koordinat latitude tidak valid.",
            "latitude.between" => "Koordinat latitude harus antara -90 sampai 90.",
            "longitude.required" => "Koordinat GPS tidak ditemukan. Pastikan GPS aktif.",
            "longitude.numeric" => "Format koordinat longitude tidak valid.",
            "longitude.between" => "Koordinat longitude harus antara -180 sampai 180.",
            "fotoCapture.required" => "Foto wajah wajib diambil menggunakan kamera."
        ]);

        // Validasi koordinat tidak boleh 0,0
        if ($this->latitude == 0 && $this->longitude == 0) {
            $this->dispatch("swal", [
                "title" => "Koordinat Tidak Valid!",
                "text" => "Koordinat GPS tidak boleh 0,0. Pastikan GPS perangkat Anda aktif dan akurat.",
                "icon" => "error",
                "confirmButtonColor" => "#4f46e5"
            ]);
            return;
        }

        // Check if already clocked in
        if ($this->presensi && $this->presensi->jam_masuk) {
            $this->dispatch("swal", [
                "title" => "Sudah Absen Masuk!",
                "text" => "Anda sudah melakukan absen masuk hari ini pada pukul " . $this->presensi->jam_masuk,
                "icon" => "info",
                "confirmButtonColor" => "#4f46e5"
            ]);
            return;
        }

        $user = Auth::user();
        $lokasi = null;

        // Validasi lokasi (multi-location atau fallback)
        if (!empty($this->lokasiAbsensi)) {
            $found = false;
            foreach ($this->lokasiAbsensi as $lok) {
                $distance = $this->calculateDistance(
                    $this->latitude,
                    $this->longitude,
                    $lok['latitude'],
                    $lok['longitude']
                );

                \Log::info('FacePresensi - Jarak ke lokasi ' . $lok['nama'], [
                    'distance' => $distance,
                    'radius' => $lok['radius'],
                    'dalam_radius' => $distance <= $lok['radius']
                ]);

                if ($distance <= $lok['radius']) {
                    $found = true;
                    $lokasi = $lok;
                    $this->lokasiId = $lok['id'];
                    break;
                }
            }

            if (!$found) {
                $this->dispatch("swal", [
                    "title" => "Lokasi Tidak Valid!",
                    "text" => "Anda berada di luar radius lokasi yang diizinkan untuk presensi. Pastikan Anda berada di area kampus atau lokasi kerja yang terdaftar.",
                    "icon" => "error",
                    "confirmButtonColor" => "#4f46e5"
                ]);
                return;
            }
        } else {
            // Fallback validation
            $distance = $this->calculateDistance(
                $this->latitude,
                $this->longitude,
                $this->campusLat,
                $this->campusLon
            );

            if ($distance > $this->radius) {
                $this->dispatch("swal", [
                    "title" => "Lokasi Tidak Valid!",
                    "text" => "Anda berada " . round($distance) . " meter dari kampus. Jarak maksimal yang diizinkan adalah " . $this->radius . " meter.",
                    "icon" => "error",
                    "confirmButtonColor" => "#4f46e5"
                ]);
                return;
            }
        }

        // Simpan foto face capture
        try {
            $imageData = $this->fotoCapture;
            if (strpos($imageData, 'data:image') === 0) {
                $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
            }
            $imageData = str_replace(' ', '+', $imageData);
            $imageDecoded = base64_decode($imageData);

            $fotoName = 'face_presensi_' . $user->user_detail_id . '_' . now()->timestamp . '.jpg';
            Storage::disk('public')->put('presensi/' . $fotoName, $imageDecoded);
        } catch (\Exception $e) {
            \Log::error('FacePresensi - Error saving photo: ' . $e->getMessage());
            $this->dispatch("swal", [
                "title" => "Gagal Menyimpan Foto!",
                "text" => "Terjadi kesalahan saat menyimpan foto: " . $e->getMessage(),
                "icon" => "error",
                "confirmButtonColor" => "#4f46e5"
            ]);
            return;
        }

        // Determine status (hadir/terlambat)
        $jamMasuk = now()->format('H:i:s');
        $status = 'hadir';
        $terlambat = 0;

        if ($this->jadwal) {
            if (isset($this->jadwal->shift)) {
                $hours = $this->jadwal->shift->getHoursForDate(now());
                $jadwalMasuk = Carbon::createFromFormat('H:i:s', $hours['masuk']);
            } elseif (isset($this->jadwal->jadwalKerja)) {
                $jadwalMasuk = Carbon::createFromFormat('H:i:s', $this->jadwal->jadwalKerja->jam_masuk);
            }

            if (isset($jadwalMasuk)) {
                $actualMasuk = Carbon::createFromFormat('H:i:s', $jamMasuk);
                $batasOntime = $jadwalMasuk->copy()->addMinutes($this->gracePeriod);

                if ($actualMasuk->gt($batasOntime)) {
                    $status = 'terlambat';
                    $terlambat = $actualMasuk->diffInMinutes($jadwalMasuk);
                }
            }
        }

        // Save presensi
        Presensi::create([
            'user_detail_id' => $user->user_detail_id,
            'tanggal' => $this->today->toDateString(),
            'jam_masuk' => $jamMasuk,
            'latitude_masuk' => $this->latitude,
            'longitude_masuk' => $this->longitude,
            'foto_masuk' => 'presensi/' . $fotoName,
            'lokasi_id' => $this->lokasiId,
            'status' => $status,
            'terlambat' => $terlambat,
            'metode' => 'face_recognition',
        ]);

        $this->dispatch("swal", [
            "title" => "Absen Masuk Berhasil!",
            "text" => "Presensi masuk Anda telah dicatat pada pukul " . substr($jamMasuk, 0, 5) . " dengan verifikasi wajah.",
            "icon" => "success",
            "confirmButtonColor" => "#4f46e5"
        ]);

        $this->checkStatus();
    }

    public function clockOut()
    {
        // Validasi enrollment
        if (!$this->isEnrolled) {
            $this->dispatch("swal", [
                "title" => "Wajah Belum Terdaftar!",
                "text" => "Silakan daftarkan wajah Anda terlebih dahulu di menu Profil.",
                "icon" => "error",
                "confirmButtonColor" => "#4f46e5"
            ]);
            return;
        }

        // Validasi wajah harus cocok dengan data enrollment
        if (!$this->faceVerified) {
            $this->dispatch("swal", [
                "title" => "Wajah Belum Diverifikasi!",
                "text" => "Wajah Anda harus dicocokkan terlebih dahulu. Klik 'Verifikasi Wajah' dan pastikan wajah cocok dengan data terdaftar.",
                "icon" => "error",
                "confirmButtonColor" => "#4f46e5"
            ]);
            return;
        }

        $this->validate([
            "latitude" => "required|numeric|between:-90,90",
            "longitude" => "required|numeric|between:-180,180",
            "fotoCapture" => "required",
        ], [
            "latitude.required" => "Koordinat GPS tidak ditemukan. Pastikan GPS aktif.",
            "latitude.numeric" => "Format koordinat latitude tidak valid.",
            "latitude.between" => "Koordinat latitude harus antara -90 sampai 90.",
            "longitude.required" => "Koordinat GPS tidak ditemukan. Pastikan GPS aktif.",
            "longitude.numeric" => "Format koordinat longitude tidak valid.",
            "longitude.between" => "Koordinat longitude harus antara -180 sampai 180.",
            "fotoCapture.required" => "Foto wajah wajib diambil menggunakan kamera."
        ]);

        // Validasi koordinat tidak boleh 0,0
        if ($this->latitude == 0 && $this->longitude == 0) {
            $this->dispatch("swal", [
                "title" => "Koordinat Tidak Valid!",
                "text" => "Koordinat GPS tidak boleh 0,0. Pastikan GPS perangkat Anda aktif dan akurat.",
                "icon" => "error",
                "confirmButtonColor" => "#4f46e5"
            ]);
            return;
        }

        // Check if already clocked in
        if (!$this->presensi || !$this->presensi->jam_masuk) {
            $this->dispatch("swal", [
                "title" => "Belum Absen Masuk!",
                "text" => "Anda harus melakukan absen masuk terlebih dahulu sebelum pulang.",
                "icon" => "error",
                "confirmButtonColor" => "#4f46e5"
            ]);
            return;
        }

        // Check if already clocked out
        if ($this->presensi->jam_keluar) {
            $this->dispatch("swal", [
                "title" => "Sudah Absen Pulang!",
                "text" => "Anda sudah melakukan absen pulang hari ini pada pukul " . $this->presensi->jam_keluar,
                "icon" => "info",
                "confirmButtonColor" => "#4f46e5"
            ]);
            return;
        }

        $user = Auth::user();
        $lokasi = null;

        // Validasi lokasi (multi-location atau fallback)
        if (!empty($this->lokasiAbsensi)) {
            $found = false;
            foreach ($this->lokasiAbsensi as $lok) {
                $distance = $this->calculateDistance(
                    $this->latitude,
                    $this->longitude,
                    $lok['latitude'],
                    $lok['longitude']
                );

                \Log::info('FacePresensi ClockOut - Jarak ke lokasi ' . $lok['nama'], [
                    'distance' => $distance,
                    'radius' => $lok['radius'],
                    'dalam_radius' => $distance <= $lok['radius']
                ]);

                if ($distance <= $lok['radius']) {
                    $found = true;
                    $lokasi = $lok;
                    $this->lokasiId = $lok['id'];
                    break;
                }
            }

            if (!$found) {
                $this->dispatch("swal", [
                    "title" => "Lokasi Tidak Valid!",
                    "text" => "Anda berada di luar radius lokasi yang diizinkan untuk presensi. Pastikan Anda berada di area kampus atau lokasi kerja yang terdaftar.",
                    "icon" => "error",
                    "confirmButtonColor" => "#4f46e5"
                ]);
                return;
            }
        } else {
            // Fallback validation
            $distance = $this->calculateDistance(
                $this->latitude,
                $this->longitude,
                $this->campusLat,
                $this->campusLon
            );

            if ($distance > $this->radius) {
                $this->dispatch("swal", [
                    "title" => "Lokasi Tidak Valid!",
                    "text" => "Anda berada " . round($distance) . " meter dari kampus. Jarak maksimal yang diizinkan adalah " . $this->radius . " meter.",
                    "icon" => "error",
                    "confirmButtonColor" => "#4f46e5"
                ]);
                return;
            }
        }

        // Simpan foto face capture
        try {
            $imageData = $this->fotoCapture;
            if (strpos($imageData, 'data:image') === 0) {
                $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
            }
            $imageData = str_replace(' ', '+', $imageData);
            $imageDecoded = base64_decode($imageData);

            $fotoName = 'face_presensi_' . $user->user_detail_id . '_' . now()->timestamp . '.jpg';
            Storage::disk('public')->put('presensi/' . $fotoName, $imageDecoded);
        } catch (\Exception $e) {
            \Log::error('FacePresensi - Error saving photo: ' . $e->getMessage());
            $this->dispatch("swal", [
                "title" => "Gagal Menyimpan Foto!",
                "text" => "Terjadi kesalahan saat menyimpan foto: " . $e->getMessage(),
                "icon" => "error",
                "confirmButtonColor" => "#4f46e5"
            ]);
            return;
        }

        $jamKeluar = now()->format('H:i:s');

        // Update presensi dengan jam keluar
        $this->presensi->jam_keluar = $jamKeluar;
        $this->presensi->latitude_keluar = $this->latitude;
        $this->presensi->longitude_keluar = $this->longitude;
        $this->presensi->foto_keluar = 'presensi/' . $fotoName;
        // lokasi_id sudah ter-set saat clock in, tidak perlu update
        $this->presensi->save();

        $this->dispatch("swal", [
            "title" => "Absen Pulang Berhasil!",
            "text" => "Presensi pulang Anda telah dicatat pada pukul " . substr($jamKeluar, 0, 5) . " dengan verifikasi wajah.",
            "icon" => "success",
            "confirmButtonColor" => "#4f46e5"
        ]);

        $this->checkStatus();
    }

    public function render()
    {
        return view('livewire.dashboard.presensi.face-presensi');
    }
}
