# 🏛️ Rencana Pengembangan Sistem HR Universitas Pahlawan

> Dokumen indeks utama — lihat file terpisah untuk detail setiap modul.

---

## 📁 Struktur Dokumen

| File                    | Modul                              | Status           |
| ----------------------- | ---------------------------------- | ---------------- |
| `PLAN.md`               | **Indeks Utama** (file ini)        | ✅               |
| `PLAN-01-FONDASI.md`    | Fondasi Sistem & Keamanan          | 🟢 Selesai       |
| `PLAN-02-UI.md`         | Antarmuka Pengguna (UI/UX)         | 🟢 Selesai       |
| `PLAN-03-DATABASE.md`   | Arsitektur Database                | 🟢 Selesai       |
| `PLAN-04-ADMIN.md`      | Modul Administrasi                 | 🟡 Dalam Proses  |
| `PLAN-05-PERSONAL.md`   | Modul Personal (Pegawai & Dosen)   | 🟡 Dalam Proses  |
| `PLAN-06-AKADEMIK.md`   | Modul Akademik                     | 🔴 Belum Dimulai |
| `PLAN-07-PRESENSI.md`   | Modul Presensi & Jadwal Lanjutan   | 🔴 Belum Dimulai |
| `PLAN-08-PENGGAJIAN.md` | Modul Penggajian & Finansial       | 🔴 Belum Dimulai |
| `PLAN-09-KINERJA.md`    | Modul Kinerja (SKP & Evaluasi)     | 🔴 Belum Dimulai |
| `PLAN-10-REKRUTMEN.md`  | Modul Rekrutmen & Onboarding       | 🔴 Belum Dimulai |
| `PLAN-11-PELATIHAN.md`  | Modul Pelatihan & Pengembangan SDM | 🔴 Belum Dimulai |
| `PLAN-12-LAPORAN.md`    | Modul Laporan & Analitik (BI)      | 🔴 Belum Dimulai |
| `PLAN-13-NOTIFIKASI.md` | Modul Notifikasi & Komunikasi      | 🔴 Belum Dimulai |
| `PLAN-14-INTEGRASI.md`  | Integrasi Eksternal & API Gateway  | 🔴 Belum Dimulai |
| `PLAN-15-KEAMANAN.md`   | Keamanan Lanjutan & Audit          | 🔴 Belum Dimulai |

---

## 🗺️ Peta Jalan Global (Timeline Estimasi)

```
Q1 2025 ████████████████████ Fondasi, UI, Database, Admin Dasar
Q2 2025 ░░░░████████████████ Presensi, Personal, Kinerja Dasar
Q3 2025 ░░░░░░░░████████████ Penggajian, Rekrutmen, Pelatihan
Q4 2025 ░░░░░░░░░░░░████████ Akademik, Laporan BI, Integrasi
Q1 2026 ░░░░░░░░░░░░░░░░████ Keamanan Lanjutan, Notifikasi, Polish
```

---

## 🎯 Ringkasan Statistik

- **Total Fitur Direncanakan:** ~180+ fitur
- **Sudah Selesai:** ~98 fitur (54%)
- **Dalam Proses:** ~3 fitur (2%)
- **Belum Dimulai:** ~79 fitur (44%)

### 📊 Progress Modul Admin (PLAN-04)
- ✅ Master Data Dasar: Agama, Bank, Pendidikan
- ✅ Sinkronisasi API Sains UP: Otomatis & Manual (Pegawai/Dosen)
- ✅ Unit Kerja: CRUD dengan hirarki & tree view
- ✅ Jabatan: CRUD dengan kategorisasi
- ✅ Golongan & Pangkat: CRUD dengan gaji pokok
- ✅ Fakultas & Prodi: CRUD dengan relasi
- ✅ Lokasi Absensi: Multi-location geofencing
- ✅ Status Kepegawaian: CRUD dengan seeder
- ✅ Audit Logs: Activity logging dengan Spatie
- ✅ Security Dashboard: Monitoring login & IP blocking
- ✅ Maintenance Mode: Toggle, message, IP whitelist
- ✅ Backup & Restore: Jadwal otomatis & manajemen manual
- ✅ Auto-Sync Penugasan: Sinkronisasi otomatis Dosen/Pegawai ke Shift Reguler

---

## 🔑 Legenda Status

| Simbol | Keterangan                      |
| ------ | ------------------------------- |
| `[x]`  | ✅ Selesai & Production-ready   |
| `[~]`  | 🔄 Sedang dikerjakan / WIP      |
| `[ ]`  | ⬜ Belum dimulai                |
| `[!]`  | ⚠️ Perlu revisi / ada bug       |
| `[?]`  | ❓ Masih dalam diskusi/evaluasi |

---

## ⚠️ Catatan Penting untuk AI

> Hal-hal yang **HARUS** diperhatikan saat mengerjakan task pengembangan.

### 📝 Model yang Memerlukan LogsActivity Trait

Saat membuat/memodifikasi model, tambahkan trait `LogsActivity` untuk mencatat perubahan data:

```php
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class NamaModel extends Model
{
    use HasUuids, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
```

**Model yang sudah menggunakan LogsActivity:**
- ✅ User
- ✅ Jabatan
- ✅ Golongan
- ✅ Presensi
- ✅ UnitKerja
- ✅ StatusKepegawaian

### 🚀 Push ke GitHub (WAJIB!)

**⚠️ PENTING: Setiap pengerjaan fitur HARUS disertakan push ke GitHub!**

#### Workflow Standar:
1. **Selesaikan fitur/modul** yang sedang dikerjakan
2. **Commit dengan format terstruktur** (lihat template di bawah)
3. **Push ke GitHub** segera setelah commit
4. **Update dokumentasi** (PLAN.MD, STATUS_PENGERJAAN.md)

#### Format Commit Message (WAJIB):
```
feat(module): Judul singkat fitur

Add:
- Fitur baru yang ditambahkan
- Component/file baru yang dibuat

Update:
- Perubahan pada fitur existing
- Refactoring atau improvement

Edit:
- Perbaikan kecil pada code
- Perubahan konfigurasi

Fix:
- Bug yang diperbaiki
- Error yang diselesaikan
```

#### Contoh Commit Message:
```
feat(admin): Implement Master Data Sync with Chunking

Add:
- Artisan command 'sync:master-data' for automated sync
- Progress bar UI for sync operations

Update:
- Sync.php with page-by-page processing
- SainsApiService with dynamic mapping

Fix:
- Timeout error by implementing chunking
```

#### Command Git:
```bash
git add .
git commit -m "feat(module): deskripsi"
git push origin main
```

### 📋 Checklist Lainnya

- [x] **Lokasi Khusus per Unit:** Opsional, lokasi khusus untuk fakultas/unit tertentu.
- [x] **Jam Operasional per Lokasi:** Opsional, lokasi hanya valid pada jam tertentu. (Sudah diimplementasikan via Operasional Hours di Lokasi)
- [x] **Automated Shift Assignment:** Fitur Auto-Sync untuk Dosen & Pegawai ke jadwal Reguler.
- [ ] Pastikan UI konsisten dengan komponen MaryUI / Tailwind
- [ ] Selalu periksa apakah ada update pada tabel database, jika iya buatkan migration baru (hindari mengubah yang lama jika sudah production)
- [ ] Gunakan Livewire 3 features (#[Rule], #[Layout], dst) sebisa mungkin
- [ ] Jika Ada Tambahan Dari Ai Lanjutkan disini

---

_Diperbarui: 2025 · Universitas Pahlawan HR System_
