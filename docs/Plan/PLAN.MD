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

### 🚀 Push ke GitHub

Setiap kali menyelesaikan satu fitur utama atau modul:
1. Commit dengan pesan yang jelas (format: `feat(module): deskripsi`)
2. Push ke branch yang sesuai
3. Jika fitur selesai, buat PR ke main branch

### 📋 Checklist Lainnya

- [ ] Pastikan UI konsisten dengan komponen MaryUI / Tailwind
- [ ] Selalu periksa apakah ada update pada tabel database, jika iya buatkan migration baru (hindari mengubah yang lama jika sudah production)
- [ ] Gunakan Livewire 3 features (#[Rule], #[Layout], dst) sebisa mungkin
- [ ] Jika Ada Tambahan Dari Ai Lanjutkan disini

---

_Diperbarui: 2025 · Universitas Pahlawan HR System_
