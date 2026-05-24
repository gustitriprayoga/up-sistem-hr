# 📅 PLAN-07: Modul Presensi & Jadwal Lanjutan

> Sistem absensi cerdas berbasis biometrik, geofencing, dan manajemen shift dinamis.

---

## 7.1 Konfigurasi Jadwal Kerja

- [x] Inisialisasi seeder `JadwalKerja` (shift awal)
- [x] **Dynamic Daily Schedule:** Jam kerja berbeda per hari (Senin-Kamis, Jumat, Sabtu) dalam satu shift.
- [x] **Ramadhan Schedule Support:** Konfigurasi khusus jam kerja bulan puasa.
- [ ] **Builder Jadwal Visual:** Antarmuka drag-and-drop untuk membuat shift kerja
- [x] **Multi-Shift Support:** Pagi, Siang, Malam, Fleksibel, WFH (Work From Home) (Implementasi Shift Satpam & Reguler)
- [ ] **Jadwal Rotasi Otomatis:** Sistem gilir shift mingguan/bulanan otomatis
- [ ] **Template Jadwal:** Simpan & terapkan template jadwal per unit/departemen
- [x] **Pengecualian Jadwal:** Pegawai tertentu dengan jam kerja non-standar (Assign per Pegawai selesai)

## 7.2 Mekanisme Absensi

- [x] **UI Presensi Mandiri** (Glassmorphism Dashboard)
- [x] **Rekam Absensi Masuk/Pulang** (Selfie + Geolocation)
- [x] **Geofencing Validasi:** Radius validasi jarak absen vs lokasi kampus (multi-lokasi)
- [x] **Logika Keterlambatan:** Hitung menit terlambat vs jam masuk jadwal
- [x] **Toleransi Keterlambatan:** Konfigurasi batas toleransi (misal: 15 menit grace period)
- [x] **Absensi Multi-Titik:** Dukung absen di beberapa gedung/kampus berbeda dengan validasi otomatis
- [ ] **Absensi via QR Code:** Generate QR unik per sesi untuk absen masuk/keluar
- [ ] **Verifikasi Wajah (Face Recognition):** Deteksi wajah sebelum absen direkam
- [ ] **Anti-Spoofing (Liveness Detection):** Cegah foto/video digunakan untuk curang
- [ ] **Absensi Offline Mode:** Buffer lokal jika tidak ada koneksi, sync otomatis saat online

## 7.3 Manajemen Ketidakhadiran

- [x] **Kategori Ketidakhadiran:** Sakit, Izin, Alpha, Dinas Luar, WFH, Cuti
- [x] **Upload Bukti Dukung:** Lampirkan foto surat dokter (Sakit) atau surat tugas (Dinas Luar)
- [ ] **Workflow Approval:** Notifikasi ke atasan via WA/Email saat ada pengajuan baru
- [ ] **Sinkronisasi Cuti:** Pengurangan jatah cuti otomatis saat pengajuan disetujui

## 7.4 Monitoring & Rekapitulasi

- [x] **Riwayat Absensi Personal:** Tampilan kalender bulanan absensi per pegawai
- [x] **Rekap Harian Admin:** Dashboard real-time siapa yang hadir/tidak hari ini
- [x] **Detail Presensi Modal:** Modal detail dengan foto presensi & peta lokasi akurat (marker user + lokasi terdaftar)
- [x] **Pengaturan Multi-Lokasi Terpusat:** Kelola semua lokasi absensi dari halaman Pengaturan Presensi
- [x] **Rekap Bulanan Per Unit:** Laporan presensi per departemen/fakultas (Format CSV dengan statistik lengkap)
- [x] **Export Excel/PDF:** Unduh rekap presensi untuk keperluan penggajian (Format CSV, bisa dibuka di Excel)
- [x] **Laporan Keterlambatan:** Ranking keterlambatan & frekuensi per pegawai dengan export CSV
- [x] **Robust Data Handling:** Penyeragaman casing status (lowercase) dan inisialisasi default stats untuk stabilitas dashboard.

## 7.5 Fitur Lanjutan (Next Phase)
- [ ] **Integrasi API WhatsApp:** Notifikasi absen & reminder otomatis via WA
- [ ] **Workflow Approval Lanjutan:** Verifikasi pengajuan izin/sakit dengan notifikasi real-time.
- [ ] **Anomali Deteksi:** Tandai pola absen mencurigakan (GPS jauh, jam aneh)

## 7.5 Integrasi Mesin Absensi Fisik

- [ ] **Import Data Fingerprint:** Sinkronisasi dari mesin absensi sidik jari (format .dat/CSV)
- [ ] **Mapping ID Pegawai:** Hubungkan ID mesin fisik ke akun sistem
- [ ] **Reconciliation Report:** Bandingkan data mesin vs data app, tandai perbedaan

---

_Modul: Presensi & Jadwal · Status: 🟡 Sedang Berjalan (Fitur Inti: Shift, Geofencing, Riwayat, Izin, & Reporting Selesai)_
