# 👤 PLAN-05: Modul Personal (Pegawai & Dosen)

> Manajemen siklus hidup SDM, dari data identitas hingga riwayat karir.

---

## 5.1 Sinkronisasi & Profil Utama

- [x] **Engine Sinkronisasi:** Integrasi `SainsApiService` untuk Dosen & Pegawai.
- [x] **Dashboard Personal:** Ringkasan profil, status keaktifan, dan pintasan layanan mandiri.
- [x] **Identitas Lengkap:** Nama, NIP/NIDN, NIK, Tempat Tanggal Lahir, Jenis Kelamin, Agama.
- [x] **BATASAN:** API Sains adalah **Single Source of Truth** untuk identitas utama. Perubahan pada Nama/NIP/NIDN harus dilakukan di sistem Sains UP, lalu disinkronkan ke sini.

## 5.2 Riwayat & Dokumen Digital

- [x] **Riwayat Pendidikan:** Pencatatan jenjang pendidikan dari SD s/d Pendidikan Terakhir.
- [x] **Riwayat Jabatan:** Log perubahan jabatan struktural/fungsional beserta file SK.
- [x] **Riwayat Golongan:** Log kenaikan pangkat/golongan berkala.
- [x] **E-Dosir:** Manajemen dokumen digital (KTP, Ijazah, SK, Sertifikat) yang terorganisir.

## 5.3 Data Keluarga & Sosial

- [x] **Susunan Keluarga:** Data Suami/Istri dan Anak (untuk tunjangan & BPJS).
- [x] **Kontak Darurat:** Nama dan nomor telepon yang dapat dihubungi saat situasi darurat.
- [x] **BPJS & Perpajakan:** Input nomor kartu BPJS Kesehatan, Ketenagakerjaan, dan NPWP.

## 5.4 Layanan Mandiri (Self-Service)

- [x] **Update Profil Mandiri:** Pegawai dapat mengusulkan perubahan data (butuh verifikasi Admin HR).
- [x] **Interactive Profile Enforcement:** Sistem kunci sidebar (SweetAlert2) untuk mewajibkan kelengkapan data sebelum akses modul inti.
- [x] **Unduh Kartu Pegawai:** Fitur cetak kartu pegawai digital.
