# 🎓 PLAN-06: Modul Akademik (HR Context)

> Jembatan data akademik yang relevan untuk manajemen sumber daya manusia.

---

## 6.1 Sinkronisasi Data Mahasiswa

- [x] **Engine Mahasiswa:** Sinkronisasi NIM, Nama, dan Status dari API Sains.
- [x] **Manajemen Asisten:** Identifikasi mahasiswa yang bertugas sebagai Asisten Laboratorium/Dosen.
- [x] **User Account Mahasiswa:** Pembuatan akun otomatis untuk akses terbatas (jika diperlukan).

## 6.2 Konteks Fakultas & Program Studi

- [x] **Master Fakultas:** Daftar seluruh fakultas di Universitas Pahlawan.
- [x] **Master Prodi:** Daftar program studi beserta kode kementrian (jika ada).
- [x] **Mapping SDM ke Akademik:** Menghubungkan Dosen/Staf ke Homebase (Prodi/Fakultas) masing-masing.

## 6.3 Monitoring Beban Kerja (Overview)

- [x] **Overview Mengajar:** Menampilkan ringkasan beban mengajar dosen (diambil dari API Sains).
- [x] **Validasi Sertifikasi:** Sinkronisasi data Serdos (Sertifikasi Dosen).
- [X] **BATASAN:** Modul ini **TIDAK** mengelola nilai, kurikulum, atau administrasi perkuliahan. Fokus hanya pada identitas akademik yang berpengaruh pada administrasi SDM.
