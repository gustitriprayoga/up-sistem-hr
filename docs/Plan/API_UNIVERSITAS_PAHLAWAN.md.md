# API_UNIVERSITAS_PAHLAWAN.md

# Dokumentasi API Sistem Informasi Akademik

# Universitas Pahlawan Tuanku Tambusai

> **Untuk AI Coding Agent:** Baca seluruh file ini sebelum mengintegrasikan API apapun.
> File ini adalah referensi lengkap seluruh endpoint API SAINS Universitas Pahlawan.
> Base URL, parameter, header, dan contoh respons WAJIB diikuti persis seperti yang tertulis.

---

## 🌐 INFORMASI DASAR

| Properti         | Nilai                                               |
| ---------------- | --------------------------------------------------- |
| Nama Sistem      | SAINS — Sistem Akademik Informasi Nasional Satu     |
| Base URL         | `https://sains.universitaspahlawan.ac.id/api`       |
| Protokol         | HTTPS (beberapa endpoint masih HTTP — ikuti persis) |
| Format Data      | JSON                                                |
| Autentikasi      | JWT Bearer Token (diperoleh dari endpoint `/login`) |
| Default Akun Dev | Username: `1855201011`                              |

> **Catatan untuk AI:**
>
> - Semua request ke endpoint yang membutuhkan autentikasi HARUS menyertakan header `Authorization: Bearer {token}`.
> - Token diperoleh dari endpoint `/login` dan bersifat sementara (ada waktu kadaluarsa / `exp`).
> - Gunakan akun default `1855201011` untuk keperluan pengembangan dan pengujian master data.

---

## 🔐 AUTENTIKASI

### 1. Login

Endpoint untuk mendapatkan JWT token. Token ini digunakan di semua request yang memerlukan autentikasi.

| Properti     | Nilai                                                |
| ------------ | ---------------------------------------------------- |
| Method       | `POST`                                               |
| URL          | `https://sains.universitaspahlawan.ac.id/api/login`  |
| Content-Type | `application/x-www-form-urlencoded` atau `form-data` |
| Auth         | Tidak diperlukan                                     |

**Parameter Request:**

| Parameter  | Tipe   | Wajib | Keterangan        |
| ---------- | ------ | ----- | ----------------- |
| `username` | string | YES   | NIM / NIDN / NIP  |
| `password` | string | YES   | Password pengguna |

**Contoh Request (cURL):**

```bash
curl -X POST https://sains.universitaspahlawan.ac.id/api/login \
  -d "username=1855201011" \
  -d "password=PASSWORD_ANDA"
```

**Contoh Respons Sukses (`200 OK`):**

```json
{
    "isSuccess": 200,
    "message": "login berhasil!",
    "id": 2416,
    "username": "1855201011",
    "role": "mahasiswa",
    "email": "",
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiIsImp0aSI6IjRmMWcyM2ExMmFhIn0..."
}
```

**Penjelasan Field Respons:**

| Field       | Tipe    | Keterangan                                                  |
| ----------- | ------- | ----------------------------------------------------------- |
| `isSuccess` | integer | Kode status HTTP (`200` = berhasil)                         |
| `message`   | string  | Pesan hasil login                                           |
| `id`        | integer | ID unik pengguna di database                                |
| `username`  | string  | Username yang digunakan login (NIM / NIDN / NIP)            |
| `role`      | string  | Peran pengguna: `mahasiswa`, `dosen`, atau `pegawai`        |
| `email`     | string  | Email pengguna (bisa kosong string `""`)                    |
| `token`     | string  | JWT Bearer Token — simpan dan gunakan di request berikutnya |

> **Catatan untuk AI:**
>
> - Setelah login, simpan nilai `token` dan `role` dari respons.
> - Gunakan `role` untuk menentukan endpoint profil yang tepat (lihat Bagian 2).
> - Token JWT mengandung claim `exp` (expiration time) — handle token expired dengan re-login.

---

## 👤 DATA PROFIL PENGGUNA

Setelah login, gunakan nilai `role` dari respons login untuk memanggil endpoint profil yang sesuai.

> **Logika pemilihan endpoint untuk AI:**
>
> ```
> if role == "mahasiswa"  →  GET /api/mahasiswa?username={username}
> if role == "dosen"      →  GET /api/dosen?username={username}
> if role == "pegawai"    →  GET /api/pegawai?username={username}
> ```

---

### 2. Profil Mahasiswa

| Properti | Nilai                                                                      |
| -------- | -------------------------------------------------------------------------- |
| Method   | `GET`                                                                      |
| URL      | `http://sains.universitaspahlawan.ac.id/api/mahasiswa?username={username}` |
| Auth     | Bearer Token (dari login)                                                  |

**Parameter Query:**

| Parameter  | Tipe   | Wajib | Keterangan                      |
| ---------- | ------ | ----- | ------------------------------- |
| `username` | string | YES   | NIM mahasiswa yang sedang login |

**Contoh Respons Sukses:**

```json
{
    "respon": "true",
    "data": {
        "nim": "1855201011",
        "nama": "GUSTI TRI PRAYOGA",
        "semester": null,
        "status": null,
        "prodi": "TEKNIK INFORMATIKA",
        "fakultas": "FAKULTAS TEKNIK",
        "sks": null
    }
}
```

**Penjelasan Field `data`:**

| Field      | Tipe    | Nullable | Keterangan                             |
| ---------- | ------- | -------- | -------------------------------------- |
| `nim`      | string  | NO       | Nomor Induk Mahasiswa                  |
| `nama`     | string  | NO       | Nama lengkap mahasiswa (huruf kapital) |
| `semester` | integer | YES      | Semester aktif saat ini                |
| `status`   | string  | YES      | Status akademik (aktif, cuti, dll.)    |
| `prodi`    | string  | NO       | Nama program studi                     |
| `fakultas` | string  | NO       | Nama fakultas                          |
| `sks`      | integer | YES      | Total SKS yang telah ditempuh          |

---

### 3. Profil Dosen

| Properti | Nilai                                                                  |
| -------- | ---------------------------------------------------------------------- |
| Method   | `GET`                                                                  |
| URL      | `http://sains.universitaspahlawan.ac.id/api/dosen?username={username}` |
| Auth     | Bearer Token (dari login)                                              |

**Parameter Query:**

| Parameter  | Tipe   | Wajib | Keterangan            |
| ---------- | ------ | ----- | --------------------- |
| `username` | string | YES   | NIDN dosen yang login |

**Contoh Respons Sukses:**

```json
{
    "respon": "true",
    "data": {
        "nidn": "1004069002",
        "nama": "RIZKI RAHMAWATI LESTARI, S.KM, M.Kes",
        "prodi": "KESEHATAN MASYARAKAT",
        "fakutlas": "FAKULTAS ILMU KESEHATAN"
    }
}
```

**Penjelasan Field `data`:**

| Field      | Tipe   | Nullable | Keterangan                                                                     |
| ---------- | ------ | -------- | ------------------------------------------------------------------------------ |
| `nidn`     | string | NO       | Nomor Induk Dosen Nasional                                                     |
| `nama`     | string | NO       | Nama lengkap beserta gelar akademik                                            |
| `prodi`    | string | NO       | Nama program studi tempat dosen mengajar                                       |
| `fakutlas` | string | NO       | ⚠️ **TYPO di API** — key-nya `fakutlas` bukan `fakultas`. Baca dengan key ini. |

> **Catatan untuk AI tentang typo:**
>
> ```php
> // PHP — baca dari key yang salah eja
> $fakultas = $data['fakutlas'];
>
> // JavaScript
> const fakultas = data.fakutlas;
> ```

---

### 4. Profil Pegawai

| Properti | Nilai                                                                    |
| -------- | ------------------------------------------------------------------------ |
| Method   | `GET`                                                                    |
| URL      | `http://sains.universitaspahlawan.ac.id/api/pegawai?username={username}` |
| Auth     | Bearer Token (dari login)                                                |

**Parameter Query:**

| Parameter  | Tipe   | Wajib | Keterangan             |
| ---------- | ------ | ----- | ---------------------- |
| `username` | string | YES   | NIP pegawai yang login |

**Contoh Respons Sukses:**

```json
{
    "respon": "true",
    "data": {
        "nip": "101029074",
        "nama": "GUSTI TRI PRAYOGA",
        "jabatan_struktural": null,
        "jabatan_fungsional": null,
        "devisi": "",
        "unit_kerja": "Rektorat"
    }
}
```

**Penjelasan Field `data`:**

| Field                | Tipe   | Nullable | Keterangan                                                                 |
| -------------------- | ------ | -------- | -------------------------------------------------------------------------- |
| `nip`                | string | NO       | Nomor Induk Pegawai                                                        |
| `nama`               | string | NO       | Nama lengkap pegawai                                                       |
| `jabatan_struktural` | string | YES      | Jabatan struktural                                                         |
| `jabatan_fungsional` | string | YES      | Jabatan fungsional                                                         |
| `devisi`             | string | NO       | ⚠️ **TYPO di API** — key-nya `devisi` bukan `divisi`. Baca dengan key ini. |
| `unit_kerja`         | string | NO       | Unit kerja atau departemen pegawai                                         |

> **Catatan untuk AI tentang typo:**
>
> ```php
> // PHP
> $divisi = $data['devisi'];
>
> // JavaScript
> const divisi = data.devisi;
> ```

---

## 🏫 MASTER DATA

> Semua endpoint master data memerlukan autentikasi.
> Untuk pengembangan, gunakan token dari akun default: `username=1855201011`.

---

### 5. Daftar Fakultas

| Properti | Nilai                                                  |
| -------- | ------------------------------------------------------ |
| Method   | `GET`                                                  |
| URL      | `https://sains.universitaspahlawan.ac.id/api/fakultas` |
| Auth     | Bearer Token                                           |

**Contoh Respons Sukses:**

```json
{
    "respon": "true",
    "data": [
        {
            "id_sms": "FAI",
            "nm_lemb": "FAKULTAS AGAMA ISLAM"
        }
    ]
}
```

**Penjelasan Field:**

| Field     | Tipe   | Keterangan                                                |
| --------- | ------ | --------------------------------------------------------- |
| `id_sms`  | string | Kode unik fakultas — digunakan sebagai filter di API lain |
| `nm_lemb` | string | Nama lengkap fakultas                                     |

---

### 6. Daftar Program Studi (Semua)

| Properti | Nilai                                               |
| -------- | --------------------------------------------------- |
| Method   | `GET`                                               |
| URL      | `https://sains.universitaspahlawan.ac.id/api/prodi` |
| Auth     | Bearer Token                                        |

**Contoh Respons Sukses:**

```json
{
    "respon": "true",
    "data": [
        {
            "id_sms": "13201",
            "nm_lemb": "KESEHATAN MASYARAKAT",
            "id_induk_sms": "FIK"
        }
    ]
}
```

**Penjelasan Field:**

| Field          | Tipe   | Keterangan                                                        |
| -------------- | ------ | ----------------------------------------------------------------- |
| `id_sms`       | string | Kode unik program studi                                           |
| `nm_lemb`      | string | Nama program studi                                                |
| `id_induk_sms` | string | Kode fakultas induk — merujuk ke `id_sms` di endpoint `/fakultas` |

**Mapping Jenjang Pendidikan berdasarkan `id_sms`:**

> **Catatan untuk AI:** API tidak mengembalikan jenjang secara langsung.
> Gunakan mapping berikut di sisi aplikasi untuk menentukan jenjang dari kode prodi.

| `id_sms` | Jenjang |
| -------- | ------- |
| `86122`  | S2      |
| `46201`  | S1      |
| `61209`  | S1      |
| `60206`  | S1      |
| `13211`  | S1      |
| `74201`  | S1      |
| `14201`  | S1      |
| `15201`  | S1      |
| `13201`  | S1      |
| `94202`  | S1      |
| `88203`  | S1      |
| `86207`  | S1      |
| `86206`  | S1      |
| `85201`  | S1      |
| `84202`  | S1      |
| `61212`  | S1      |
| `54231`  | S1      |
| `26201`  | S1      |
| `55201`  | S1      |
| `22201`  | S1      |
| `15901`  | Profesi |
| `86906`  | Profesi |
| `14901`  | Profesi |
| `15301`  | D4      |
| `15401`  | D3      |
| `14401`  | D3      |

**Contoh Implementasi (PHP):**

```php
$mappingJenjang = [
    '86122' => 'S2',
    '46201' => 'S1',
    '61209' => 'S1',
    '60206' => 'S1',
    '13211' => 'S1',
    '74201' => 'S1',
    '14201' => 'S1',
    '15201' => 'S1',
    '13201' => 'S1',
    '94202' => 'S1',
    '88203' => 'S1',
    '86207' => 'S1',
    '86206' => 'S1',
    '85201' => 'S1',
    '84202' => 'S1',
    '61212' => 'S1',
    '54231' => 'S1',
    '26201' => 'S1',
    '55201' => 'S1',
    '22201' => 'S1',
    '15901' => 'Profesi',
    '86906' => 'Profesi',
    '14901' => 'Profesi',
    '15301' => 'D4',
    '15401' => 'D3',
    '14401' => 'D3',
];

// Penggunaan
$jenjang = $mappingJenjang[$prodi['id_sms']] ?? 'Tidak Diketahui';
```

---

### 7. Program Studi Berdasarkan Fakultas

| Properti | Nilai                                                                          |
| -------- | ------------------------------------------------------------------------------ |
| Method   | `GET`                                                                          |
| URL      | `http://sains.universitaspahlawan.ac.id/api/prodifakultas?kodefakultas={kode}` |
| Auth     | Bearer Token                                                                   |

**Parameter Query:**

| Parameter      | Tipe   | Wajib | Keterangan                                         |
| -------------- | ------ | ----- | -------------------------------------------------- |
| `kodefakultas` | string | YES   | Kode fakultas — ambil dari `id_sms` di `/fakultas` |

**Contoh Request:**

```
GET /api/prodifakultas?kodefakultas=FT
```

---

## 📋 DATA LIST (PAGINATED)

> Semua endpoint list menggunakan pagination dengan parameter `page`.
> Mulai dari `page=1` dan tambah nilai `page` hingga data kosong untuk mengambil semua data.

---

### 8. List Pegawai

| Properti | Nilai                                                             |
| -------- | ----------------------------------------------------------------- |
| Method   | `GET`                                                             |
| URL      | `http://sains.universitaspahlawan.ac.id/api/listpegawai?page={n}` |
| Auth     | Bearer Token                                                      |

**Parameter Query:**

| Parameter | Tipe    | Wajib | Default | Keterangan    |
| --------- | ------- | ----- | ------- | ------------- |
| `page`    | integer | YES   | `1`     | Nomor halaman |

---

### 9. List Dosen

| Properti | Nilai                                                           |
| -------- | --------------------------------------------------------------- |
| Method   | `GET`                                                           |
| URL      | `http://sains.universitaspahlawan.ac.id/api/listdosen?page={n}` |
| Auth     | Bearer Token                                                    |

**Parameter Query:**

| Parameter | Tipe    | Wajib | Default | Keterangan    |
| --------- | ------- | ----- | ------- | ------------- |
| `page`    | integer | YES   | `1`     | Nomor halaman |

---

### 10. List Mahasiswa

Endpoint ini mendukung tiga mode. Pilih mode berdasarkan kebutuhan:

#### Mode A — Semua Mahasiswa (Paginated)

```
GET /api/listmahasiswa?page={n}
```

| Parameter | Tipe    | Wajib | Keterangan    |
| --------- | ------- | ----- | ------------- |
| `page`    | integer | YES   | Nomor halaman |

**Contoh:** `GET /api/listmahasiswa?page=1`

#### Mode B — Filter Angkatan + Halaman

```
GET /api/listmahasiswa?angkatan={tahun}&page={n}
```

| Parameter  | Tipe    | Wajib | Keterangan                   |
| ---------- | ------- | ----- | ---------------------------- |
| `angkatan` | integer | YES   | Tahun masuk (contoh: `2024`) |
| `page`     | integer | YES   | Nomor halaman                |

**Contoh:** `GET /api/listmahasiswa?angkatan=2024&page=2`

#### Mode C — Cari Berdasarkan NIM

```
GET /api/listmahasiswa?nim={nim}
```

| Parameter | Tipe   | Wajib | Keterangan                |
| --------- | ------ | ----- | ------------------------- |
| `nim`     | string | YES   | NIM mahasiswa yang dicari |

**Contoh:** `GET /api/listmahasiswa?nim=1855201011`

> **Catatan untuk AI:**
>
> - Mode B dan Mode C tidak dapat digabung dalam satu request.
> - Untuk mengambil semua data, gunakan Mode A dengan loop `page` mulai dari `1`.
> - Hentikan loop saat respons `data` kosong atau `respon` bukan `"true"`.

---

## 🔁 ALUR KERJA UMUM

### Alur Login dan Ambil Profil

```
STEP 1: POST /api/login dengan username + password
        → Simpan: token, role, username dari respons

STEP 2: Berdasarkan role:
        mahasiswa → GET /api/mahasiswa?username={username}
        dosen     → GET /api/dosen?username={username}
        pegawai   → GET /api/pegawai?username={username}
        → Simpan data profil pengguna

STEP 3: Gunakan token di header semua request berikutnya:
        Authorization: Bearer {token}
```

### Alur Ambil Semua Data List (Looping Halaman)

```
page = 1
LOOP:
  GET /api/listmahasiswa?page={page}
  JIKA data kosong atau respon != "true" → BERHENTI
  Simpan data dari halaman ini
  page = page + 1
```

### Contoh Header Authorization

```http
GET /api/fakultas HTTP/1.1
Host: sains.universitaspahlawan.ac.id
Authorization: Bearer eyJ0eXAiOiJKV1Qi...
Accept: application/json
```

---

## ⚠️ RINGKASAN CATATAN PENTING UNTUK AI

| #   | Masalah                        | Detail                                                                      |
| --- | ------------------------------ | --------------------------------------------------------------------------- |
| 1   | Typo field dosen               | Key `fakutlas` (bukan `fakultas`) — baca persis dari JSON respons           |
| 2   | Typo field pegawai             | Key `devisi` (bukan `divisi`) — baca persis dari JSON respons               |
| 3   | Field nullable                 | `semester`, `sks`, `status`, `jabatan_struktural` dll. bisa bernilai `null` |
| 4   | Token kadaluarsa               | Implementasikan re-login otomatis saat token expired                        |
| 5   | Campuran HTTP dan HTTPS        | Beberapa endpoint menggunakan `http://` — ikuti URL persis di dokumentasi   |
| 6   | Akun default hanya untuk dev   | `1855201011` tidak boleh digunakan di environment production                |
| 7   | Mapping jenjang tidak dari API | Hitung jenjang di sisi aplikasi menggunakan tabel mapping `id_sms`          |
| 8   | Pagination mulai dari 1        | Parameter `page` dimulai dari `1`, bukan `0`                                |

---

## 📊 RINGKASAN SEMUA ENDPOINT

| No  | Nama                      | Method | Endpoint                                       | Auth  |
| --- | ------------------------- | ------ | ---------------------------------------------- | ----- |
| 1   | Login                     | POST   | `/api/login`                                   | Tidak |
| 2   | Profil Mahasiswa          | GET    | `/api/mahasiswa?username={nim}`                | Token |
| 3   | Profil Dosen              | GET    | `/api/dosen?username={nidn}`                   | Token |
| 4   | Profil Pegawai            | GET    | `/api/pegawai?username={nip}`                  | Token |
| 5   | Daftar Fakultas           | GET    | `/api/fakultas`                                | Token |
| 6   | Daftar Semua Prodi        | GET    | `/api/prodi`                                   | Token |
| 7   | Prodi per Fakultas        | GET    | `/api/prodifakultas?kodefakultas={kode}`       | Token |
| 8   | List Pegawai              | GET    | `/api/listpegawai?page={n}`                    | Token |
| 9   | List Dosen                | GET    | `/api/listdosen?page={n}`                      | Token |
| 10  | List Mahasiswa (Semua)    | GET    | `/api/listmahasiswa?page={n}`                  | Token |
| 11  | List Mahasiswa (Angkatan) | GET    | `/api/listmahasiswa?angkatan={tahun}&page={n}` | Token |
| 12  | Cari Mahasiswa by NIM     | GET    | `/api/listmahasiswa?nim={nim}`                 | Token |

---

_# AKHIR FILE — API_UNIVERSITAS_PAHLAWAN.md_
