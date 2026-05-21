# Sistem Informasi HR & Kepegawaian - Universitas Pahlawan

Sistem Informasi HR & Kepegawaian (HRIS) Universitas Pahlawan adalah aplikasi berbasis web yang dirancang khusus untuk mengelola data kepegawaian, memantau kinerja, presensi, cuti, serta layanan administrasi lainnya bagi dosen dan tenaga kependidikan (pegawai) di lingkungan Universitas Pahlawan Tuanku Tambusai.

## 🚀 Fitur Utama (Saat Ini)

Aplikasi ini masih dalam tahap pengembangan aktif. Berikut adalah modul dan fitur yang sudah selesai dan dapat digunakan:

### 1. Sistem Inti & Keamanan
- **Autentikasi Terpusat:** Terintegrasi dengan API Sains Universitas Pahlawan untuk kemudahan login (SSO).
- **Manajemen Role & Hak Akses (RBAC):** Sistem multi-level menggunakan `spatie/laravel-permission` (Admin, Dosen, Pegawai).
- **Log Aktivitas:** Pencatatan riwayat perubahan data (CRUD) secara otomatis dengan `spatie/laravel-activitylog`.
- **Security Dashboard:** Monitoring statistik login, deteksi IP mencurigakan, dan fitur pemblokiran akses.
- **Mode Pemeliharaan (Maintenance):** Kontrol akses sistem untuk pemeliharaan rutin dengan fitur IP Whitelist.
- **Backup & Restore Otomatis:** Pencadangan database terjadwal (per jam/hari/minggu) dan manajemen file backup manual.

### 2. Modul Administrasi (Admin)
- **Master Data Management:** Pengelolaan penuh (CRUD) untuk data referensi utama:
  - Unit Kerja (Hirarki Organisasi: Rektorat, Biro, Lembaga, Fakultas, Prodi).
  - Status Kepegawaian (PNS, Tetap Yayasan, Kontrak, Honor).
  - Jabatan (Struktural, Akademik, Fungsional).
  - Golongan Kepangkatan & Pangkat Terkait.
- **Manajemen Pegawai:**
  - Menampilkan daftar seluruh dosen dan pegawai dalam *datatable* interaktif.
  - Informasi statistik real-time terkait status dan jumlah pengguna.
  - Tampilan profil detail pegawai lengkap (Tab Data Pribadi, Akademik, Karir, dan Berkas).
  - Sinkronisasi massal data pegawai via API Sains.
  - Pengubahan/Edit data pegawai secara manual (jika diperlukan oleh Admin).
- **Pengaturan Akses Pengguna:** Memberikan *Role* (peran) tertentu ke akun pengguna secara instan.

### 3. Modul Layanan Personal (Dosen/Pegawai)
- **Manajemen Profil:**
  - Melengkapi dan merombak profil mandiri secara komprehensif.
  - Mengisi Riwayat Pendidikan dan Jabatan secara historis.
- **Digital Dossier (Manajemen Berkas):**
  - Mengunggah berkas vital seperti KTP, KK, NPWP, dan BPJS.
  - Fitur "Modal Preview" yang elegan untuk meninjau *file* PDF maupun gambar secara langsung tanpa berpindah halaman.

### 4. UI/UX
- **Desain Modern:** Menggunakan gaya *Glassmorphism*, transisi mulus, bayangan lembut, dan elemen UI membulat (*rounded*).
- **Responsive Dashboard:** Sidebar pintar yang menyesuaikan opsi menu berdasarkan *Role* pengguna yang sedang *login*.
- **Interaksi Halus:** Memanfaatkan *SweetAlert2* untuk pemberitahuan sukses dan konfirmasi bahaya (hapus data).
- **PWA Ready:** Aplikasi siap ditingkatkan menjadi *Progressive Web App*.

## 🛠️ Stack Teknologi
- **Framework:** [Laravel 11](https://laravel.com/)
- **Frontend / Fullstack:** [Livewire 3](https://livewire.laravel.com/) + Alpine.js
- **Styling:** [Tailwind CSS](https://tailwindcss.com/)
- **Database:** MySQL
- **Manajemen State/UI:** Blade Components, SweetAlert2

## 🗓️ Rencana Pengembangan Berikutnya (Roadmap)

Setelah fondasi sistem dan manajemen master data ini selesai, berikut adalah rencana pengembangan yang akan segera kita kerjakan:

**1. Modul Presensi & Kehadiran (Prioritas)**
   - Fitur rekam absensi harian berbasis lokasi/jam (jika kebijakan WFH diterapkan) atau sekadar verifikasi kehadiran.
   - Dashboard rekapitulasi kehadiran (sakit, izin, alpa, cuti) untuk bahan penggajian.
   
**2. Modul Manajemen Cuti**
   - Halaman form pengajuan cuti secara mandiri oleh dosen/pegawai.
   - Sistem *approval* (persetujuan) berjenjang (dari Kaprodi/Atasan ke HRD).
   - Validasi sisa kuota cuti tahunan masing-masing pengguna.

**3. Modul Kinerja & Penggajian**
   - Pembuatan dan evaluasi Sasaran Kinerja Pegawai (SKP) bulanan/tahunan.
   - Distribusi dan manajemen slip gaji (dapat diunduh langsung sebagai file PDF).

---
*Dikembangkan dengan penuh semangat untuk kemajuan administrasi di Universitas Pahlawan.*
