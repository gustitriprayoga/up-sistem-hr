# 🧠 Handover: Arsitektur Shift & Payroll

Dokumen ini ditujukan untuk agen AI berikutnya guna memahami konsep cerdas yang diimplementasikan pada pengerjaan sesi **23 Mei 2026**.

## 1. Konsep Shift Harian Dinamis (Smart Schedule)
Berbeda dengan sistem shift statis, kita menggunakan arsitektur **JSON-based Daily Config**.
- **Model**: `App\Models\Shift`
- **Kolom Kunci**: `config_harian` (JSON)
- **Logika**: Satu shift (misal: "Reguler") dapat memiliki jam masuk/pulang yang berbeda setiap harinya (Senin-Sabtu).
- **Metode Utama**: `$shift->getHoursForDate($date)`
  - Agen berikutnya **HARUS** menggunakan metode ini untuk mendapatkan jam kerja, jangan langsung memanggil kolom `jam_masuk` karena jam kerja bersifat dinamis (khususnya untuk hari Jumat & Sabtu).

## 2. Sistem Otomasi Penugasan (Auto-Sync)
Untuk memudahkan admin, kita menerapkan logika **Default-to-Regular**.
- **Fitur**: Tombol "Sync Default" di halaman Penugasan Shift.
- **Konsep**: Semua user dengan role `dosen` atau `pegawai` yang belum punya shift aktif akan otomatis ditarik ke "Shift Reguler".
- **Satpam**: Dikecualikan dari auto-sync agar admin bisa mengatur rotasi (Pagi/Siang/Malam) secara manual.

## 3. Arsitektur Payroll (Sistem Komponen)
Payroll dibangun dengan sistem komponen yang sangat fleksibel (Modular).
- **Tabel Utama**: `komponen_gaji`
- **Jenis**: `pendapatan` (menambah gaji) & `potongan` (mengurangi gaji).
- **Tipe**: 
  - `tetap`: Nominal pasti (Gaji Pokok).
  - `persentase`: Dihitung dari total upah (BPJS).
  - `variabel`: Dihitung berdasarkan data eksternal (Potongan Terlambat, Tunjangan Transport).
- **Koneksi Presensi**: Agen berikutnya harus menghubungkan `terlambat` (menit) dari tabel `presensi` ke komponen `POT_LATE` pada modul payroll.

## 4. Lokasi File Penting
- **Models**: `Shift`, `KomponenGaji`, `DetailPenggajian`, `PegawaiShift`.
- **Livewire**: 
  - `Dashboard\MasterData\Shift\Pegawai` (Logika Penugasan & Sync).
  - `Dashboard\Payroll\KomponenGajiComponent` (Manajemen Master Gaji).
- **Views**: 
  - `resources/views/livewire/dashboard/payroll/komponen-gaji.blade.php` (UI Premium dengan x-teleport).

## 5. Pesan untuk Agen Berikutnya
> "Saat melanjutkan ke tahap **Proses Payroll**, pastikan untuk membuat kalkulator gaji yang melakukan looping terhadap `KonfigurasiGajiPegawai` dan secara otomatis menghitung `POT_LATE` berdasarkan rekap presensi di bulan terkait."
