# 💰 PLAN-08: Modul Penggajian & Finansial

> Sistem payroll terintegrasi dengan komponen gaji, potongan, pajak, dan distribusi slip gaji digital.

---

## 8.1 Struktur Komponen Gaji

- [ ] **Gaji Pokok:** Berdasarkan golongan/pangkat (sesuai tabel Permendikbud / BKN)
- [ ] **Tunjangan Jabatan:** Fungsional, struktural, dan akademik (Profesor, Lektor, dll)
- [ ] **Tunjangan Keluarga:** Tunjangan istri/suami & tunjangan anak (max 2 anak)
- [ ] **Tunjangan Kemahalan / Beras:** Sesuai regulasi ASN / kebijakan universitas
- [ ] **Tunjangan Kinerja (Tukin):** Berdasarkan hasil evaluasi SKP
- [x] **Uang Makan & Transportasi:** Auto-calculate berdasarkan kehadiran aktual per bulan (dari RekapitulasiPresensi)
- [ ] **Tunjangan Sertifikasi Dosen:** Tunjangan profesi dosen (TPD) / BOPTN
- [ ] **Honorarium Mengajar:** Kalkulasi otomatis dari data beban mengajar (SKS)
- [ ] **Lembur:** Hitung otomatis lembur berdasarkan data presensi vs jadwal

## 8.2 Potongan & Kewajiban

- [x] **Potongan BPJS Kesehatan:** Auto-calculate 1% dari gaji pokok (konfigurabel via Pengaturan)
- [x] **Potongan BPJS Ketenagakerjaan (JHT, JP):** Auto-calculate JHT 2% + JP 1% dari gaji pokok
- [x] **Potongan PPh 21:** Kalkulasi otomatis dengan metode TER (PP 58/2023, Kategori A)
- [ ] **Potongan Iuran Pensiun:** Untuk ASN / Tapera
- [ ] **Potongan Koperasi / Pinjaman:** Manajemen cicilan potong gaji
- [ ] **Potongan Sanksi / Disiplin:** Terhubung ke modul sanksi
- [x] **Potongan Ketidakhadiran:** Denda keterlambatan (Rp1.000/menit) + Potongan Alpha (Rp100.000/hari)

## 8.3 Proses Penggajian (Payroll Engine)

- [x] **Inisialisasi Periode Gaji:** Buka/tutup periode penggajian per bulan
- [x] **Kalkulasi Otomatis:** Generate slip gaji semua pegawai dalam satu klik (Basic Implementation)
- [x] **Preview Sebelum Finalisasi:** Review total pengeluaran sebelum dikunci
- [x] **Lock Payroll:** Kunci data gaji agar tidak bisa diubah setelah disetujui
- [ ] **Koreksi Gaji:** Mekanisme penyesuaian/koreksi setelah payroll berjalan
- [ ] **Gaji Rapel:** Hitung kenaikan gaji yang berlaku surut (rapel)
- [ ] **THR (Tunjangan Hari Raya):** Kalkulasi & distribusi THR Lebaran/Natal

## 8.4 Slip Gaji Digital

- [x] **Generate Slip PDF:** Slip gaji per pegawai dengan template berlogo universitas (Fullscreen Interactive Preview Modal)
- [x] **Portal Slip Mandiri:** Pegawai akses & download slip sendiri kapan saja (Akses Mandiri/Self-Service untuk Pegawai)
- [x] **Kirim Slip via Email:** Queue job otomatis dengan attachment PDF
- [ ] **Kirim Slip via WhatsApp:** Integrasi API WA Gateway (Fonnte/Wablas)
- [x] **Riwayat Slip 5 Tahun:** Akses arsip slip gaji hingga 5 tahun ke belakang (Filter Tahun Terintegrasi di Portal Mandiri)
- [ ] **Tanda Tangan Digital:** Slip gaji dengan e-signature pejabat berwenang

## 8.5 Laporan Keuangan Penggajian

- [x] **Rekapitulasi Gaji Bulanan:** Total pengeluaran gaji per departemen/fakultas (Format Excel Spreadsheet dengan Header & Layout yang Terformat Rapi)
- [x] **Laporan BPJS Kesehatan:** Data iuran 1% (pegawai) & 4% (pemberi kerja) beserta ekspor format CSV
- [x] **Laporan BPJS Ketenagakerjaan:** Data iuran JHT, JKK, JKM, dan JP sesuai regulasi terbaru dengan ekspor CSV
- [x] **Laporan Pajak PPh 21:** Generate laporan untuk pelaporan e-SPT (Format CSV)
- [ ] **Bukti Potong 1721-A1:** Generate otomatis untuk seluruh pegawai
- [ ] **Rekonsiliasi Bank:** Upload konfirmasi transfer dari bank, cocokkan dengan data
- [ ] **Dashboard Tren Penggajian:** Grafik tren biaya SDM per kuartal/tahun

## 8.6 Manajemen Bank & Rekening

- [ ] **Data Rekening Pegawai:** Kelola nomor rekening dan nama bank per pegawai
- [ ] **Multi-Bank Support:** BRI, BNI, Mandiri, BTN, BSI, dll
- [ ] **File Transfer Bank:** Generate file transfer massal format bank (BRI HOST-TO-HOST, dll)
- [ ] **Verifikasi Rekening:** Validasi nomor rekening sebelum proses transfer

---

## 8.7 Fitur Tambahan (Next Phase)
- [ ] **Integrasi API WhatsApp:** Kirim notifikasi slip gaji otomatis via WA
- [ ] **Slip Gaji Terenkripsi:** PDF slip diproteksi password (misal: tanggal lahir pegawai)

---

_Modul: Penggajian & Finansial · Status: 🟡 Sedang Berjalan (Komponen, Payroll Engine + Auto BPJS/PPh21/Presensi, Preview Slip PDF, Ekspor Excel/CSV, dan Portal Slip Mandiri Selesai)_
