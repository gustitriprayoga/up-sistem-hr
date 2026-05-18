# Rencana Pengembangan Sistem HR Universitas Pahlawan

Dokumen ini berfungsi sebagai peta jalan (_roadmap_) dan penanda status dari seluruh fitur yang direncanakan untuk dibangun pada Sistem HR Universitas Pahlawan.

## 1. Fondasi Sistem & Keamanan

- [x] Instalasi Framework (Laravel 11/13 & Livewire 3).
- [x] Konfigurasi Database (MySQL) & Migrasi Awal.
- [x] Manajemen Akses Berbasis Peran (Spatie Permission: Admin, Dosen, Pegawai).
- [x] Sinkronisasi Autentikasi dengan API Sains Kampus.
- [x] Penanganan Sesi Pengguna & Logika Middleware.
- [x] **Dashboard Artisan Console (Admin Only):** Eksekusi perintah sistem (migrate, optimize, custom) via UI eksklusif `/artisan`.
- [x] **Log Aktivitas Sistem:** Pencatatan otomatis perubahan data (CRUD) menggunakan Spatie Activitylog.
- [x] **Fix UUID Subject ID:** Perbaikan tipe data pada `activity_log` untuk mendukung Primary Key berbasis UUID.

## 2. Antarmuka Pengguna (UI/UX)

- [x] Desain Landing Page (HomePage) dengan _Glassmorphism_ & Animasi.
- [x] Halaman Tentang (About).
- [x] Halaman Pusat Bantuan (FAQ & Kontak).
- [x] Halaman Login (Responsive & Terintegrasi API).
- [x] Layout Dashboard Dinamis (Sidebar responsif sesuai hak akses pengguna).
- [x] **Restrukturisasi Sidebar:** Pemisahan kategori Menu Utama, Kepegawaian, Pengaturan Sistem, Layanan Mandiri, dan Akademik.
- [x] Navigasi Pintar (Profil Dropdown & Mobile Menu).
- [x] **Audit Navigasi:** Implementasi tombol "Kembali" & Breadcrumb di seluruh halaman fungsional.
- [x] **Sistem Notifikasi Standard:** **Wajib** menggunakan **SweetAlert2** untuk seluruh notifikasi sistem (konfirmasi, sukses, error, peringatan).
- [x] **Halaman Status:** Implementasi halaman "Under Development" & Error Page (401, 403, 404, 500, 503) dengan animasi CSS/SVG standalone.

## 3. Arsitektur Database (Master & Transaksional)

- [x] Migrasi Master Data Dasar (Agama, Golongan, Jabatan, Bank, dll).
- [x] Migrasi Master Fakultas & Program Studi (dengan relasi hirarki & jenjang).
- [x] Skrip Seeder Sinkronisasi Data Master dari API Universitas Pahlawan.
- [x] Pemisahan Tabel User & Detail Peran secara Individual.
- [x] Migrasi Modul Presensi & Jadwal (Implementasi Model & Relasi UUID).
- [x] Migrasi Modul Cuti & Izin.
- [x] Migrasi Modul Penggajian.
- [x] Migrasi Modul Kinerja (SKP) & Pelatihan.
- [x] Migrasi Modul Dokumen & Sanksi.

## 4. Modul Administrasi (Khusus Admin)

- [x] **Manajemen Pegawai**
    - [x] Menampilkan daftar pegawai (Datatable modern dengan statistik real-time).
    - [x] Detail profil pegawai lengkap (Sistem Tab: Pribadi, Akademik, Riwayat, Berkas).
    - [x] Tambah / Edit data pegawai secara manual.
- [ ] **Sistem & Konfigurasi**
    - [x] **Log Aktivitas:** Monitoring perubahan data oleh pengguna.
    - [x] **Master Data:** Manajemen Fakultas, Prodi, Jabatan, Golongan (CRUD lengkap).
    - [x] **Role & Permission:** Manajemen Peran dan Hak Akses fitur.
    - [x] **Manajemen Jadwal:** Inisialisasi seeder `JadwalKerja` untuk pengaturan shift awal.
- [ ] **Laporan Kinerja & Kehadiran**
    - [ ] Dashboard rekapitulasi kehadiran seluruh pegawai.
    - [ ] Verifikasi pengajuan cuti.
    - [ ] Proses _payroll_ / penggajian bulanan.

## 5. Modul Personal (Pegawai & Dosen)

- [ ] **Presensi & Jadwal**
    - [x] **UI Presensi Mandiri:** Implementasi dashboard presensi dengan gaya _Glassmorphism_.
    - [x] **Rekam Absensi (Masuk/Pulang):** Integrasi kamera (Selfie) dan pengambilan koordinat Geolocation.
    - [x] **Anti-Upload Galeri:** Sistem dikonfigurasi untuk mewajibkan pengambilan foto langsung melalui kamera (MediaDevices API).
    - [x] **Validasi Perangkat Kamera:** Notifikasi SweetAlert2 jika kamera tidak terdeteksi atau akses ditolak.
    - [ ] **Geofencing:** Validasi radius jarak absen terhadap lokasi kampus.
    - [ ] **Logika Keterlambatan:** Perhitungan otomatis menit terlambat vs jam masuk jadwal.
    - [ ] Tampilan riwayat absensi bulanan.
- [ ] **Manajemen Cuti**
    - [ ] Form pengajuan cuti & izin.
    - [ ] Sisa kuota cuti tahunan.
    - [ ] Status pelacakan persetujuan cuti.
- [ ] **Finansial**
    - [ ] Riwayat Slip Gaji per bulan (Download PDF).
- [x] **Profil & Kinerja**
    - [x] Lihat profil mandiri (Informasi umum & detail peran).
    - [x] _Update_ profil mandiri (Lengkap dengan Edit Manual seluruh field database).
    - [x] **Manajemen Riwayat:** Pengisian data Pendidikan, Jabatan, Golongan, Keluarga, Sertifikasi, dll.
    - [x] **Digital Dossier:** Upload & Manajemen Berkas Bukti (Ijazah, SK, Sertifikat, KTP, KK, NPWP, BPJS).
    - [x] **Modal Preview:** Pratinjau berkas (Gambar/PDF) langsung di halaman detail tanpa berpindah tab.
    - [ ] Pengisian Sasaran Kinerja Pegawai (SKP).

## 6. Modul Akademik (Khusus Dosen)

- [ ] **Jadwal Mengajar**
    - [ ] Tampilan jadwal kuliah per semester.
    - [ ] (Opsional) Sinkronisasi jadwal dari API Akademik.

---

_Dokumen ini akan terus diperbarui seiring berjalannya pengembangan aplikasi._