# 🛠️ PLAN-04: Modul Administrasi & Master Data

> Pusat kendali sistem, manajemen organisasi, dan konfigurasi referensi global.

---

## 4.1 Manajemen Master Data (Referensi Dasar)

- [x] **Agama, Bank, Pendidikan Terakhir:** Pembuatan seeder dasar.
- [x] **Sinkronisasi API Sains UP:**
  - [x] Mapping `external_id` (NIP/NIDN/Username).
  - [x] Artisan Command (`sync:master-data`) untuk tarikan data rutin.
  - [x] Penjadwalan otomatis (Scheduler) setiap malam (jam 02:00).
  - [x] Halaman UI untuk trigger sinkronisasi manual (Fakultas, Prodi, Jabatan, Pegawai, Dosen).
  - [x] Mapping dinamis untuk Unit Kerja dan Status Kepegawaian.
- [!] **BATASAN:** Data yang berasal dari API Sains **TIDAK BOLEH** diubah namanya secara manual di sistem lokal untuk menjaga integritas relasi data saat sinkronisasi ulang.

## 4.2 Struktur Organisasi & Kepegawaian

- [x] **Unit Kerja:** Manajemen hirarki (Universitas -> Fakultas -> Program Studi/Biro/Lembaga).
  - [x] Migration & Model dengan UUID dan self-referencing parent_id
  - [x] Livewire CRUD dengan List View dan Tree View
  - [x] Circular reference prevention untuk parent selection
  - [x] Seeder data awal (Rektorat, Biro, Lembaga, UPT, Fakultas, Prodi)
  - [x] UI matching dengan design system (Slate/Indigo palette)
- [x] **Jabatan:** Kelola daftar jabatan struktural (Rektor, Dekan, Kaprodi) dan fungsional (Lektor, Asisten Ahli).
  - [x] CRUD dengan Livewire
  - [x] Kategorisasi jenis (Struktural, Akademik, Fungsional)
  - [x] Toggle status aktif/nonaktif
- [x] **Golongan & Pangkat:** Kelola skala golongan (I/a s/d IV/e) dan pangkat terkait.
  - [x] CRUD dengan Livewire
  - [x] Range gaji pokok (min-max)
- [x] **Fakultas:** Manajemen data fakultas.
  - [x] CRUD dengan Livewire
  - [x] Relasi dengan Unit Kerja
- [x] **Program Studi (Prodi):** Manajemen data program studi.
  - [x] CRUD dengan Livewire
  - [x] Relasi dengan Fakultas
- [x] **Status Kepegawaian:** Definisi status (PNS, Tetap Yayasan, Kontrak, Honor).
  - [x] Tabel migration sudah ada
  - [x] Livewire CRUD dengan search dan pagination
  - [x] Seeder data awal (PNS, TTY, TKT, HNR, CPNS, DPK, DTT)
  - [x] UI matching dengan design system

## 4.3 Manajemen Pengguna & Keamanan

- [x] **User Management:** Pembuatan akun (terintegrasi dengan data Pegawai).
- [x] **Role & Permission:** Implementasi Spatie Laravel Permission (Super Admin, Admin HR, Pimpinan HR, Keuangan, Pegawai).
- [x] **Audit Logs:** Pencatatan setiap perubahan data sensitif (siapa, kapan, apa yang diubah).
  - [x] Spatie Laravel Activitylog package terinstall
  - [x] Livewire component dengan search & filter (event, subject)
  - [x] View dengan design system yang konsisten
  - [x] Menu sidebar di Pengaturan Sistem
  - [x] Model penting menggunakan LogsActivity trait (User, Jabatan, Golongan, Presensi, UnitKerja, StatusKepegawaian)
- [x] **Security Dashboard:** Monitoring percobaan login dan akses tidak sah.
  - [x] Livewire component dengan statistik login
  - [x] Deteksi IP mencurigakan (3+ percobaan gagal)
  - [x] Fitur block/unblock IP address
  - [x] Tabel aktivitas keamanan terbaru
  - [x] Filter periode (7/30/90 hari)
  - [x] UI matching dengan design system

## 4.4 Pengaturan Sistem

- [x] **Konfigurasi Global:** Nama universitas, logo, alamat, dan kontak resmi (Sebagian via Pengaturan Presensi/Geofencing).
- [x] **Maintenance Mode:** Fitur untuk mengunci akses sistem saat pemeliharaan.
  - [x] Livewire component dengan toggle on/off
  - [x] Custom maintenance message
  - [x] IP whitelist untuk akses darurat
  - [x] Middleware untuk blocking non-admin users
  - [x] Custom maintenance view (503)
  - [x] Inisialisasi seeder `JadwalKerja` (shift awal)
- [x] **Dynamic Daily Schedule:** Jam kerja berbeda per hari (Senin-Kamis, Jumat, Sabtu) dalam satu shift.
- [x] **Ramadhan Schedule Support:** Konfigurasi khusus jam kerja bulan puasa.
- [x] **Builder Jadwal Visual:** Antarmuka drag-and-drop untuk membuat shift kerja
- [x] **Multi-Shift Support:** Pagi, Siang, Malam, Fleksibel, WFH (Work From Home)
- [x] **Backup & Restore:** Penjadwalan backup database otomatis.
  - [x] Livewire component untuk list, create, download, delete backup
  - [x] View dengan stats cards dan list table
  - [x] Artisan command `backup:run` untuk automated backup
  - [x] Scheduling task harian otomatis
  - [x] Menu sidebar di Pengaturan Sistem

## 4.5 Manajemen Lokasi Absensi (Multi-Location Geofencing)

- [x] **Tabel Lokasi Absensi:** Migration dan model untuk menyimpan multiple location (Kampus 1, Kampus 2, dst).
- [x] **CRUD Lokasi:** Tambah, edit, hapus, dan aktifkan/nonaktifkan lokasi absensi.
- [x] **Peta Interaktif:** Visualisasi semua lokasi di peta dengan radius masing-masing.
- [x] **Integrasi Presensi:** Validasi absensi terhadap semua lokasi aktif secara otomatis.
- [x] **Logging Lokasi:** Presensi mencatat lokasi mana yang digunakan user.
- [x] **Lokasi Khusus per Unit:** Opsional, lokasi khusus untuk fakultas/unit tertentu.
- [x] **Jam Operasional per Lokasi:** Opsional, lokasi hanya valid pada jam tertentu.
