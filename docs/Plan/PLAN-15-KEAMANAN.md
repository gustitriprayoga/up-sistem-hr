# 🛡️ PLAN-15: Keamanan Lanjutan & Audit Sistem

> Lapisan keamanan enterprise-grade, audit trail komprehensif, dan manajemen kepatuhan data.

---

## 15.1 Autentikasi & Otorisasi Lanjutan

- [x] Autentikasi via API Sains Kampus (SSO dasar)
- [ ] **Two-Factor Authentication (2FA):** TOTP (Google Authenticator) atau OTP via WA/SMS
- [ ] **Session Management:** Lihat & kelola semua sesi aktif (device, IP, lokasi, waktu)
- [ ] **Paksa Logout Sesi Lain:** Admin/user bisa terminasi sesi mencurigakan dari jarak jauh
- [ ] **Password Policy:** Aturan kekuatan password, masa berlaku, & riwayat password
- [ ] **Brute Force Protection:** Lockout akun setelah N kali gagal login + CAPTCHA
- [ ] **IP Whitelist:** Batasi akses panel admin hanya dari IP tertentu (opsional)
- [ ] **Login Anomali Detection:** Peringatan jika login dari lokasi/device yang tidak biasa

## 15.2 Manajemen Peran & Hak Akses (RBAC Lanjutan)

- [x] Spatie Permission (Admin, Dosen, Pegawai, Pimpinan HR) — dasar
- [ ] **Permission Granular per Fitur:** Toggle on/off setiap permission secara individual
- [ ] **Role Turunan (Hierarchical Role):** Dekan > Kaprodi > Dosen, Kabag > Kasubag > Staf
- [ ] **Temporary Access:** Berikan akses sementara (misal: 7 hari) lalu otomatis dicabut
- [ ] **Delegation of Authority:** Pegawai delegasikan kewenangan ke pengganti saat cuti panjang
- [ ] **Audit Permission Changes:** Catat setiap perubahan hak akses — siapa mengubah apa kapan

## 15.3 Audit Trail & Log

- [x] Spatie Activitylog — CRUD dasar
- [ ] **Log Detail Perubahan:** Tampilkan nilai lama vs nilai baru per field yang diubah
- [ ] **Log Login/Logout:** Rekam semua aktivitas masuk/keluar beserta metadata
- [ ] **Log Ekspor Data:** Catat setiap kali data sensitif diunduh (siapa, kapan, format apa)
- [ ] **Log Akses API:** Rekam semua request ke API gateway beserta response code
- [ ] **Immutable Log:** Log tidak bisa diedit/hapus — hanya append-only (perlindungan manipulasi)
- [ ] **Pencarian Log Canggih:** Filter log berdasarkan user, aksi, modul, rentang waktu
- [ ] **Ekspor Log:** Download log untuk audit internal/eksternal dalam format CSV/JSON

## 15.4 Keamanan Data & Privasi (PDPA/UU PDP)

- [ ] **Enkripsi Data Sensitif:** Nomor KTP, NPWP, rekening bank dienkripsi di database
- [ ] **Data Masking:** Sembunyikan sebagian data sensitif di UI (misal: rekening ****1234)
- [ ] **Hak Akses Berbasis Kebutuhan (Need-to-Know):** Pegawai A tidak bisa lihat data gaji B
- [ ] **Consent Management:** Rekam persetujuan pegawai atas penggunaan data pribadi
- [ ] **Right to Erasure:** Mekanisme penghapusan data pegawai yang sudah keluar (sesuai retensi)
- [ ] **Data Retention Policy:** Konfigurasi berapa lama data disimpan sebelum diarsip/dihapus
- [ ] **Privacy Impact Assessment Checklist:** Checklist internal sebelum fitur baru di-deploy

## 15.5 Keamanan Infrastruktur

- [ ] **HTTPS Enforced:** Redirect semua HTTP ke HTTPS, HSTS header
- [ ] **CSP (Content Security Policy):** Header keamanan untuk mencegah XSS
- [ ] **CSRF Protection:** Laravel CSRF token di semua form (sudah ada, perlu audit menyeluruh)
- [ ] **SQL Injection Prevention:** Audit query — pastikan semua menggunakan Eloquent/prepared statement
- [ ] **File Upload Validation:** Validasi tipe, ukuran, dan scan malware file upload
- [ ] **Dependency Vulnerability Scan:** Jadwal rutin `composer audit` & `npm audit`
- [ ] **Penetration Testing Checklist:** Panduan pengujian keamanan sebelum release major

## 15.6 Backup & Disaster Recovery

- [ ] **Backup Database Otomatis:** Jadwal harian, simpan di storage terpisah (S3/Rclone)
- [ ] **Backup File Storage:** Backup folder uploads ke cloud storage
- [ ] **Retensi Backup:** Simpan 30 backup harian, 12 bulanan, 5 tahunan
- [ ] **Restore Drill:** Prosedur & jadwal simulasi pemulihan data berkala
- [ ] **Zero-Downtime Deployment:** Strategi deploy tanpa mematikan sistem (blue-green/rolling)
- [ ] **Health Check Endpoint:** `/health` endpoint untuk monitoring uptime (UptimeRobot/Cronitor)

---

_Modul: Keamanan Lanjutan · Status: 🟡 Sedang Berjalan (Role & Permission Dasar Selesai)_
