# Panduan Enterprise AI Development

# Arsitektur Laravel 13 + Livewire v3

> **Untuk AI Coding Agent:** Baca seluruh file ini sebelum menghasilkan kode apapun.
> File ini adalah sumber kebenaran tunggal (single source of truth) untuk proyek ini.
> Setiap aturan bersifat **WAJIB**, bukan opsional.

---

## 📌 INFORMASI PROYEK

| Properti    | Nilai                      |
| ----------- | -------------------------- |
| Nama Proyek | [NAMA_PROYEK_ANDA]         |
| Framework   | Laravel 13                 |
| Frontend    | Livewire v3                |
| Styling     | TailwindCSS                |
| JavaScript  | AlpineJS                   |
| Database    | MySQL / PostgreSQL         |
| Cache       | Redis                      |
| Queue       | Redis                      |
| Realtime    | Laravel Reverb             |
| Autentikasi | Laravel Breeze / Jetstream |
| Izin Akses  | Spatie Laravel Permission  |
| Testing     | PestPHP                    |
| Deployment  | Docker                     |
| Arsitektur  | Clean Architecture         |

---

## 🎯 TUJUAN FILE INI

File `AGENTS.md` adalah **rulebook utama** yang mengatur:

- Perilaku AI Coding Agent
- Standar penulisan kode oleh developer
- Kolaborasi tim
- Struktur proyek
- Standar keamanan dan arsitektur
- Standar deployment

**Semua AI assistant WAJIB mengikuti seluruh aturan dalam file ini tanpa pengecualian.**

---

## 🧠 PRINSIP INTI PENGEMBANGAN

Sistem yang dibangun HARUS memenuhi kriteria berikut:

| Prinsip          | Penjelasan Singkat                                                   |
| ---------------- | -------------------------------------------------------------------- |
| Scalable         | Mampu menangani pertumbuhan pengguna dan data                        |
| Secure           | Terlindungi dari serangan umum (XSS, SQL Injection, CSRF, dll.)      |
| Maintainable     | Mudah dipahami dan dimodifikasi oleh developer lain                  |
| Modular          | Komponen dapat dipakai ulang dan diganti secara independen           |
| Reusable         | Kode tidak duplikat; gunakan abstraksi yang tepat                    |
| Testable         | Setiap unit logika dapat diuji secara otomatis                       |
| High Performance | Respons cepat; query dan resource dioptimalkan                       |
| Enterprise Ready | Siap untuk skala bisnis besar dengan SLA tinggi                      |
| API Ready        | Mendukung integrasi eksternal via RESTful API                        |
| Mobile Friendly  | Tampilan responsif di semua ukuran layar                             |
| SEO Friendly     | Struktur URL, meta tag, dan konten mendukung indeksasi mesin pencari |

---

## 📁 STRUKTUR PROYEK

> **Catatan untuk AI:** Selalu buat file di lokasi yang sesuai dengan struktur di bawah ini.
> Jangan membuat file di luar struktur yang telah ditentukan tanpa alasan yang jelas.

```
app/
├── Actions/          # Aksi tunggal yang dapat digunakan ulang (single-purpose business logic)
├── Console/          # Artisan command kustom
├── DTOs/             # Data Transfer Objects — validasi & struktur data antar layer
├── Enums/            # Enumerasi konstanta (status, tipe, peran, dll.)
├── Events/           # Definisi event untuk event-driven architecture
├── Exceptions/       # Custom exception handler
├── Helpers/          # Fungsi helper global (gunakan dengan hemat)
├── Http/
│   ├── Controllers/  # Hanya routing & memanggil Service — TANPA logika bisnis
│   ├── Middleware/   # Interceptor request/response (auth, logging, throttle)
│   ├── Requests/     # Form Request — validasi input terpusat
│   ├── Resources/    # API Resource — transformasi output JSON
│   └── Responses/    # Wrapper response HTTP yang konsisten
├── Jobs/             # Pekerjaan antrian (queue) untuk proses berat
├── Livewire/
│   ├── Admin/        # Komponen Livewire khusus panel admin
│   ├── Frontend/     # Komponen Livewire untuk tampilan publik
│   ├── Dashboard/    # Komponen Livewire untuk dashboard pengguna
│   └── Components/   # Komponen Livewire yang dapat dipakai ulang lintas modul
├── Listeners/        # Handler untuk event yang dikirim
├── Mail/             # Kelas Mailable untuk email
├── Models/           # Eloquent Model — hanya relasi, scope, dan casting
├── Notifications/    # Notifikasi (email, SMS, database, push)
├── Observers/        # Observer model Eloquent untuk side-effect otomatis
├── Policies/         # Aturan otorisasi berbasis resource
├── Providers/        # Service Provider — registrasi binding & bootstrap
├── Repositories/     # Abstraksi akses database (interface + implementasi)
├── Rules/            # Custom validation rule
├── Services/         # Logika bisnis utama — dipanggil dari Controller/Livewire
├── Traits/           # Trait yang dapat dipakai ulang lintas kelas
└── View/             # View Composer dan View Model
bootstrap/            # Bootstrap aplikasi Laravel
config/               # Konfigurasi seluruh aplikasi
database/             # Migration, Seeder, Factory
public/               # Asset publik yang dapat diakses browser
resources/            # Blade view, CSS, JS mentah
routes/               # Definisi rute (web, api, console, channels)
storage/              # File upload, cache, log
tests/                # Semua test (Feature, Unit, Livewire)
```

---

## ⚙️ ATURAN AI — WAJIB DILAKUKAN

> AI HARUS mengikuti semua aturan di bawah ini saat menghasilkan kode.

### Arsitektur & Pola

- Gunakan **Service Layer** untuk semua logika bisnis
- Gunakan **Repository Layer** untuk semua akses database
- Gunakan **DTO** untuk memindahkan data antar layer
- Gunakan **Event-Driven Pattern** untuk side effect dan notifikasi
- Gunakan **Queue** untuk proses berat (email massal, export, import, dsb.)
- Gunakan **Policies & Gates** untuk otorisasi berbasis resource
- Terapkan prinsip **SOLID** pada setiap kelas yang dibuat
- Terapkan **PSR-12** sebagai standar penulisan kode PHP

### Laravel & Livewire

- Gunakan Laravel Best Practices sesuai versi 13
- Gunakan sintaks terbaru **Livewire v3** (tidak boleh v2)
- Gunakan **Form Request** untuk validasi input — tidak boleh validasi di Controller
- Gunakan **eager loading** (`with()`) untuk mencegah N+1 query
- Gunakan **route names** (bukan URL hardcode) di semua referensi rute
- Gunakan **database transactions** saat ada operasi tulis lebih dari satu tabel
- Gunakan **strict typing** (`declare(strict_types=1)`) di setiap file PHP

### Frontend

- Gunakan **TailwindCSS** untuk semua styling
- Gunakan **AlpineJS** untuk interaksi JavaScript ringan
- Buat komponen Livewire yang **reusable** (dapat dipakai ulang)
- Jangan gunakan **inline CSS** di Blade maupun komponen

---

## 🚫 ATURAN AI — DILARANG KERAS

> Jika AI melanggar aturan berikut, output dianggap **tidak valid** dan harus diulang.

| Larangan                                   | Alasan                                             |
| ------------------------------------------ | -------------------------------------------------- |
| Menaruh logika bisnis di Controller        | Melanggar Single Responsibility Principle          |
| Menaruh logika bisnis di Blade/View        | View hanya untuk presentasi                        |
| Logika berat di `render()` Livewire        | Menyebabkan re-render lambat dan query berulang    |
| Menggunakan inline CSS                     | Melanggar standar TailwindCSS                      |
| Menggunakan jQuery                         | Proyek menggunakan AlpineJS                        |
| Hardcode URL                               | URL bisa berubah; gunakan `route()`                |
| Hardcode nama role (misal `'admin'`)       | Gunakan konstanta Enum atau config                 |
| Menggunakan raw SQL tanpa alasan jelas     | Gunakan Eloquent atau Query Builder                |
| Menggunakan `env()` di luar file `config/` | Tidak aman di production; `env()` tidak di-cache   |
| Membuat fat controller (controller gemuk)  | Pindahkan ke Service / Action                      |
| Menduplikasi kode                          | Buat abstraksi yang dapat dipakai ulang            |
| Membuat N+1 query                          | Gunakan `with()` eager loading                     |
| Melewati validasi input                    | Semua input harus divalidasi di server             |
| Hanya mengandalkan validasi client-side    | Client-side dapat di-bypass; validasi server wajib |

---

## 🔐 ATURAN KEAMANAN

> Keamanan adalah prioritas pertama. AI HARUS menerapkan semua aturan berikut.

- **CSRF Protection** — Gunakan `@csrf` di semua form HTML
- **Validasi Upload File** — Periksa ekstensi, MIME type, dan ukuran file
- **Password Hashing** — Gunakan `Hash::make()` (bcrypt) — tidak boleh plain text
- **Signed URL** — Gunakan untuk aksi sensitif yang dikirim via email/link
- **Rate Limiting** — Terapkan di endpoint login, API, dan form publik
- **Escape Output** — Gunakan `{{ }}` di Blade (bukan `{!! !!}`) kecuali benar-benar diperlukan
- **Cegah Mass Assignment** — Selalu definisikan `$fillable` atau `$guarded` di Model
- **Validasi MIME Type** — Jangan percaya ekstensi file saja; periksa MIME type sesungguhnya

---

## 🧪 ATURAN PENGUJIAN (TESTING)

> Setiap fitur yang dibuat HARUS disertai test yang relevan.

Gunakan **PestPHP** sebagai framework testing utama.

| Jenis Test    | Cakupan                                               |
| ------------- | ----------------------------------------------------- |
| Feature Test  | Alur lengkap dari HTTP request hingga response        |
| Unit Test     | Logika terisolasi di Service, DTO, Helper, dsb.       |
| Livewire Test | Interaksi komponen Livewire (event, action, validasi) |

Penamaan test harus deskriptif:

```php
// ✅ Benar
it('cannot create user without email');
it('admin can delete any post');

// ❌ Salah
it('test create user');
it('works');
```

---

## 🚀 ATURAN PERFORMA

> Sistem harus tetap responsif di semua kondisi beban.

- **Eager Loading** — Selalu gunakan `with()` saat mengambil relasi
- **Caching** — Cache hasil query berat dengan Redis (`Cache::remember()`)
- **Chunking** — Gunakan `chunk()` atau `cursor()` saat memproses data besar
- **Queue** — Pindahkan proses berat (email, notifikasi, report) ke Job antrian
- **Optimasi Query** — Hindari `SELECT *`; pilih kolom yang dibutuhkan saja
- **Indeks Database** — Tambahkan indeks pada kolom yang sering diquery/filter

---

## 🧾 ATURAN LOGGING

> Semua aktivitas penting HARUS tercatat untuk audit dan debugging.

| Jenis Log    | Deskripsi                                                    |
| ------------ | ------------------------------------------------------------ |
| Activity Log | Catat aksi pengguna (siapa, apa, kapan, pada resource apa)   |
| Security Log | Catat percobaan login gagal, akses tidak sah, perubahan izin |
| Error Log    | Catat semua exception dengan stack trace lengkap             |

Gunakan **Spatie Laravel Activity Log** untuk activity log.
Gunakan channel log Laravel (`Log::channel()`) untuk log security dan error.

---

## 📚 ATURAN DOKUMENTASI

> Setiap proyek WAJIB menyertakan dokumentasi berikut sebelum deployment.

| Dokumen            | Isi                                                         |
| ------------------ | ----------------------------------------------------------- |
| `README.md`        | Gambaran umum proyek, fitur utama, cara instalasi cepat     |
| API Documentation  | Semua endpoint, parameter, contoh request & response        |
| Deployment Guide   | Langkah deployment ke server production (Docker, env, dsb.) |
| Installation Guide | Langkah setup lokal dari awal hingga aplikasi berjalan      |

---

## 🚨 INSTRUKSI AKHIR UNTUK AI

> Ini adalah instruksi paling penting. AI HARUS selalu mengikuti ini di setiap output.

Setiap kode yang dihasilkan AI HARUS:

1. **Bersih** — Mudah dibaca, tidak ada kode mati (dead code), indentasi konsisten
2. **Scalable** — Tidak ada asumsi yang membatasi pertumbuhan sistem
3. **Maintainable** — Developer lain dapat memahami tanpa penjelasan tambahan
4. **Aman** — Semua aturan keamanan di atas diterapkan secara default
5. **Sesuai ekosistem Laravel** — Ikuti konvensi resmi Laravel dan paket yang digunakan

Jika AI tidak yakin dengan pendekatan yang benar, pilih pendekatan yang **paling konservatif dan paling aman**.

---

---

Notes :

- Selalu Lakukan Pengecekan Apakah fitur yang akan dibuat apakah sudah ada atau belum di plan
- selalu push ke github untuk program yang sudah jadi dan berjalan dengan beberapa keterangan seperti contoh :

Update: Penambahanan Sistem Absensi
Add: Fitur Tambahan
Revision: revisi yang telah di perbaiki
Dan lainnya

---

_# AKHIR FILE — AGENTS.md (Bahasa Indonesia)_
