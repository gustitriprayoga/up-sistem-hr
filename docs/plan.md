# Rencana Pengembangan Sistem HR Universitas Pahlawan

Dokumen ini berfungsi sebagai peta jalan (*roadmap*) dan penanda status dari seluruh fitur yang direncanakan untuk dibangun pada Sistem HR Universitas Pahlawan.

## 1. Fondasi Sistem & Keamanan
- [x] Instalasi Framework (Laravel 11/13 & Livewire 3).
- [x] Konfigurasi Database (MySQL) & Migrasi Awal.
- [x] Manajemen Akses Berbasis Peran (Spatie Permission: Admin, Dosen, Pegawai).
- [x] Sinkronisasi Autentikasi dengan API Sains Kampus.
- [x] Penanganan Sesi Pengguna & Logika Middleware.
- [x] **Dashboard Artisan Console (Admin Only):** Eksekusi perintah sistem (migrate, optimize, custom) via UI eksklusif `/artisan`.
- [x] **Log Aktivitas Sistem:** Pencatatan otomatis perubahan data (CRUD) menggunakan Spatie Activitylog.

## 2. Antarmuka Pengguna (UI/UX)
- [x] Desain Landing Page (HomePage) dengan *Glassmorphism* & Animasi.
- [x] Halaman Tentang (About).
- [x] Halaman Pusat Bantuan (FAQ & Kontak).
- [x] Halaman Login (Responsive & Terintegrasi API).
- [x] Layout Dashboard Dinamis (Sidebar responsif sesuai hak akses pengguna).
- [x] **Restrukturisasi Sidebar:** Pemisahan kategori Menu Utama, Kepegawaian, Pengaturan Sistem, Layanan Mandiri, dan Akademik.
- [x] Navigasi Pintar (Profil Dropdown & Mobile Menu).
- [x] **Audit Navigasi:** Implementasi tombol "Kembali" & Breadcrumb di seluruh halaman fungsional.
- [x] **Sistem Notifikasi:** Integrasi SweetAlert2 untuk konfirmasi aksi (hapus, simpan, dll).
- [x] **Halaman Status:** Implementasi halaman "Under Development" & Error Page (401, 403, 404, 500, 503) dengan animasi CSS/SVG standalone.

## 3. Arsitektur Database (Master & Transaksional)
- [x] Migrasi Master Data Dasar (Agama, Golongan, Jabatan, Bank, dll).
- [x] Migrasi Master Fakultas & Program Studi (dengan relasi hirarki & jenjang).
- [x] Skrip Seeder Sinkronisasi Data Master dari API Universitas Pahlawan.
- [x] Pemisahan Tabel User & Detail Peran secara Individual:
  - [x] `user_details` (Data Personal Utama).
  - [x] `detail_dosen` (Atribut Akademik Dosen).
  - [x] `detail_pegawai` (Atribut Struktural Pegawai).
  - [x] `detail_mahasiswa` (Atribut Akademik Mahasiswa).
- [x] Migrasi Modul Presensi & Jadwal (Referensi ke `user_details`).
- [x] Migrasi Modul Cuti & Izin (Referensi ke `user_details`).
- [x] Migrasi Modul Penggajian (Referensi ke `user_details`).
- [x] Migrasi Modul Kinerja (SKP) & Pelatihan (Referensi ke `user_details`).
- [x] Migrasi Modul Dokumen & Sanksi (Referensi ke `user_details`).

## 4. Modul Administrasi (Khusus Admin)
- [x] **Manajemen Pegawai**
  - [x] Menampilkan daftar pegawai (Datatable modern dengan statistik real-time).
  - [x] Detail profil pegawai lengkap (Sistem Tab: Pribadi, Akademik, Riwayat, Berkas).
  - [x] Tambah / Edit data pegawai secara manual.
- [ ] **Sistem & Konfigurasi**
  - [x] **Log Aktivitas:** Monitoring perubahan data oleh pengguna.
  - [x] **Master Data:** Manajemen Fakultas, Prodi, Jabatan, Golongan (CRUD lengkap).
  - [x] **Role & Permission:** Manajemen Peran dan Hak Akses fitur.
- [ ] **Laporan Kinerja & Kehadiran**
  - [ ] Dashboard rekapitulasi kehadiran seluruh pegawai.
  - [ ] Verifikasi pengajuan cuti.
  - [ ] Proses *payroll* / penggajian bulanan.

## 5. Modul Personal (Pegawai & Dosen)
- [ ] **Presensi & Jadwal**
  - [ ] Rekam absensi (Hadir/Pulang) berbasis lokasi/waktu.
  - [ ] Tampilan riwayat absensi bulanan.
- [ ] **Manajemen Cuti**
  - [ ] Form pengajuan cuti & izin.
  - [ ] Sisa kuota cuti tahunan.
  - [ ] Status pelacakan persetujuan cuti.
- [ ] **Finansial**
  - [ ] Riwayat Slip Gaji per bulan (Download PDF).
- [x] **Profil & Kinerja**
  - [x] Lihat profil mandiri (Informasi umum & detail peran).
  - [x] *Update* profil mandiri (Lengkap dengan Edit Manual seluruh field database).
  - [x] **Manajemen Riwayat:** Pengisian data Pendidikan, Jabatan, Golongan, Keluarga, Sertifikasi, dll.
  - [x] **Digital Dossier:** Upload & Manajemen Berkas Bukti (Ijazah, SK, Sertifikat, KTP, KK, NPWP, BPJS).
  - [x] **Modal Preview:** Pratinjau berkas (Gambar/PDF) langsung di halaman detail tanpa berpindah tab.
  - [ ] Pengisian Sasaran Kinerja Pegawai (SKP).

## 6. Modul Akademik (Khusus Dosen)
- [ ] **Jadwal Mengajar**
  - [ ] Tampilan jadwal kuliah per semester.
  - [ ] (Opsional) Sinkronisasi jadwal dari API Akademik.

---
*Dokumen ini akan terus diperbarui seiring berjalannya pengembangan aplikasi.*
