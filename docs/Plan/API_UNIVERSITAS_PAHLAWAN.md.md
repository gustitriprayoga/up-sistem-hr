# API_UNIVERSITAS_PAHLAWAN.md

# Dokumentasi API — Universitas Pahlawan Tuanku Tambusai

> **Untuk AI Coding Agent:**
> File ini adalah referensi lengkap untuk mengintegrasikan sistem dengan API Universitas Pahlawan.
> Baca seluruh dokumen sebelum menulis kode apapun yang berhubungan dengan API ini.
> Semua endpoint, parameter, dan contoh respons sudah tersedia di sini.

---

## 📌 INFORMASI UMUM API

| Properti             | Nilai                                              |
| -------------------- | -------------------------------------------------- |
| Base URL             | `https://sains.universitaspahlawan.ac.id/api`      |
| Format Data          | JSON                                               |
| Autentikasi          | JWT Bearer Token (didapat dari endpoint `/login`)  |
| Protokol             | HTTPS                                              |
| Default Test Account | Username: `1855201011` / Password: (sesuai sistem) |

---

## 🔑 AUTENTIKASI

### Alur Autentikasi (Authentication Flow)

```
1. POST /login  →  Dapatkan JWT Token
2. Cek field "role" pada respons login (mahasiswa / dosen / pegawai)
3. Gunakan token sebagai Bearer Token di header Authorization untuk request selanjutnya
4. Panggil endpoint profil sesuai role untuk mendapatkan data lengkap pengguna
```

---

## 📋 DAFTAR ENDPOINT

### 1. LOGIN

| Properti      | Nilai                                               |
| ------------- | --------------------------------------------------- |
| Method        | `POST`                                              |
| URL           | `https://sains.universitaspahlawan.ac.id/api/login` |
| Auth Required | ❌ Tidak                                            |

**Parameter Request (Body / Form Data):**

| Parameter  | Tipe   | Wajib | Keterangan       |
| ---------- | ------ | ----- | ---------------- |
| `username` | string | ✅ Ya | NIM / NIDN / NIP |
| `password` | string | ✅ Ya | Password akun    |

**Contoh Respons Sukses (`200 OK`):**

```json
{
    "isSuccess": 200,
    "message": "login berhasil!",
    "id": 2416,
    "username": "1855201011",
    "role": "mahasiswa",
    "email": "",
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
}
```

**Penjelasan Field Respons:**

| Field       | Tipe    | Keterangan                                                        |
| ----------- | ------- | ----------------------------------------------------------------- |
| `isSuccess` | integer | Kode status: `200` = berhasil                                     |
| `message`   | string  | Pesan hasil login                                                 |
| `id`        | integer | ID internal pengguna dalam sistem                                 |
| `username`  | string  | Username yang digunakan login (NIM / NIDN / NIP)                  |
| `role`      | string  | Peran pengguna: `mahasiswa` / `dosen` / `pegawai`                 |
| `email`     | string  | Email pengguna (bisa kosong)                                      |
| `token`     | string  | JWT Token — simpan dan gunakan untuk semua request terautentikasi |

> **⚠️ Catatan untuk AI:**
> Setelah login, cek nilai `role` untuk menentukan endpoint profil mana yang harus dipanggil berikutnya.
> Token JWT harus disimpan dan dikirim sebagai `Authorization: Bearer {token}` pada request yang membutuhkan autentikasi.

---

### 2. PROFIL MAHASISWA

| Properti       | Nilai                                                                      |
| -------------- | -------------------------------------------------------------------------- |
| Method         | `GET`                                                                      |
| URL            | `http://sains.universitaspahlawan.ac.id/api/mahasiswa?username={username}` |
| Auth Required  | ✅ Ya (Bearer Token)                                                       |
| Digunakan Saat | `role` dari login = `"mahasiswa"`                                          |

**Parameter Query:**

| Parameter  | Tipe   | Wajib | Keterangan                 |
| ---------- | ------ | ----- | -------------------------- |
| `username` | string | ✅ Ya | NIM mahasiswa (dari login) |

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

| Field      | Tipe           | Keterangan                                        |
| ---------- | -------------- | ------------------------------------------------- |
| `nim`      | string         | Nomor Induk Mahasiswa                             |
| `nama`     | string         | Nama lengkap mahasiswa (huruf kapital)            |
| `semester` | integer / null | Semester aktif saat ini (bisa `null`)             |
| `status`   | string / null  | Status mahasiswa: aktif, cuti, dll. (bisa `null`) |
| `prodi`    | string         | Nama program studi mahasiswa                      |
| `fakultas` | string         | Nama fakultas mahasiswa                           |
| `sks`      | integer / null | Total SKS yang telah ditempuh (bisa `null`)       |

---

### 3. PROFIL DOSEN

| Properti       | Nilai                                                                  |
| -------------- | ---------------------------------------------------------------------- |
| Method         | `GET`                                                                  |
| URL            | `http://sains.universitaspahlawan.ac.id/api/dosen?username={username}` |
| Auth Required  | ✅ Ya (Bearer Token)                                                   |
| Digunakan Saat | `role` dari login = `"dosen"`                                          |

> **⚠️ Catatan untuk AI:** Perhatikan bahwa URL asli tidak memiliki tanda `=` setelah `username`
> (`?username{username}`). Saat implementasi, gunakan format yang benar: `?username={username}`.

**Parameter Query:**

| Parameter  | Tipe   | Wajib | Keterangan              |
| ---------- | ------ | ----- | ----------------------- |
| `username` | string | ✅ Ya | NIDN dosen (dari login) |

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

| Field      | Tipe   | Keterangan                                                       |
| ---------- | ------ | ---------------------------------------------------------------- |
| `nidn`     | string | Nomor Induk Dosen Nasional                                       |
| `nama`     | string | Nama lengkap dosen beserta gelar akademik                        |
| `prodi`    | string | Nama program studi tempat dosen mengajar                         |
| `fakutlas` | string | Nama fakultas (**perhatikan typo**: `fakutlas` bukan `fakultas`) |

> **⚠️ Catatan untuk AI:** Field nama fakultas di endpoint ini menggunakan key `fakutlas` (typo dari `fakultas`).
> Pastikan kode membaca key `fakutlas`, bukan `fakultas`, agar tidak terjadi `undefined`.

---

### 4. PROFIL PEGAWAI

| Properti       | Nilai                                                                    |
| -------------- | ------------------------------------------------------------------------ |
| Method         | `GET`                                                                    |
| URL            | `http://sains.universitaspahlawan.ac.id/api/pegawai?username={username}` |
| Auth Required  | ✅ Ya (Bearer Token)                                                     |
| Digunakan Saat | `role` dari login = `"pegawai"`                                          |

**Parameter Query:**

| Parameter  | Tipe   | Wajib | Keterangan               |
| ---------- | ------ | ----- | ------------------------ |
| `username` | string | ✅ Ya | NIP pegawai (dari login) |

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

| Field                | Tipe          | Keterangan                                   |
| -------------------- | ------------- | -------------------------------------------- |
| `nip`                | string        | Nomor Induk Pegawai                          |
| `nama`               | string        | Nama lengkap pegawai                         |
| `jabatan_struktural` | string / null | Jabatan struktural dalam organisasi          |
| `jabatan_fungsional` | string / null | Jabatan fungsional (bisa `null`)             |
| `devisi`             | string        | Divisi tempat pegawai bertugas (bisa kosong) |
| `unit_kerja`         | string        | Unit kerja pegawai (contoh: `"Rektorat"`)    |

---

### 5. DAFTAR FAKULTAS

| Properti      | Nilai                                                  |
| ------------- | ------------------------------------------------------ |
| Method        | `GET`                                                  |
| URL           | `https://sains.universitaspahlawan.ac.id/api/fakultas` |
| Auth Required | ✅ Ya (Bearer Token — gunakan token dari login)        |

**Contoh Respons Sukses:**

```json
{
    "respon": "true",
    "data": [
        {
            "id_sms": "FAI",
            "nm_lemb": "FAKULTAS AGAMA ISLAM"
        },
        {
            "id_sms": "FT",
            "nm_lemb": "FAKULTAS TEKNIK"
        }
    ]
}
```

**Penjelasan Field `data[]`:**

| Field     | Tipe   | Keterangan                                                     |
| --------- | ------ | -------------------------------------------------------------- |
| `id_sms`  | string | Kode unik fakultas (digunakan sebagai filter di endpoint lain) |
| `nm_lemb` | string | Nama lengkap fakultas                                          |

---

### 6. DAFTAR PROGRAM STUDI (SEMUA)

| Properti      | Nilai                                               |
| ------------- | --------------------------------------------------- |
| Method        | `GET`                                               |
| URL           | `https://sains.universitaspahlawan.ac.id/api/prodi` |
| Auth Required | ✅ Ya (Bearer Token)                                |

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

**Penjelasan Field `data[]`:**

| Field          | Tipe   | Keterangan                                               |
| -------------- | ------ | -------------------------------------------------------- |
| `id_sms`       | string | Kode unik program studi                                  |
| `nm_lemb`      | string | Nama program studi                                       |
| `id_induk_sms` | string | Kode fakultas induk (merujuk ke `id_sms` di `/fakultas`) |

**Mapping Jenjang Pendidikan Berdasarkan `id_sms`:**

> Gunakan mapping berikut untuk menentukan jenjang studi dari kode program studi.

```php
$mappingJenjang = [
    // S2 (Strata 2 / Magister)
    '86122' => 'S2',

    // S1 (Strata 1 / Sarjana)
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

    // Profesi
    '15901' => 'Profesi',
    '86906' => 'Profesi',
    '14901' => 'Profesi',

    // D4 (Diploma 4)
    '15301' => 'D4',

    // D3 (Diploma 3)
    '15401' => 'D3',
    '14401' => 'D3',
];
```

---

### 7. PROGRAM STUDI BERDASARKAN FAKULTAS

| Properti      | Nilai                                                                          |
| ------------- | ------------------------------------------------------------------------------ |
| Method        | `GET`                                                                          |
| URL           | `http://sains.universitaspahlawan.ac.id/api/prodifakultas?kodefakultas={kode}` |
| Auth Required | ✅ Ya (Bearer Token)                                                           |

**Parameter Query:**

| Parameter      | Tipe   | Wajib | Keterangan                                             |
| -------------- | ------ | ----- | ------------------------------------------------------ |
| `kodefakultas` | string | ✅ Ya | Kode fakultas dari field `id_sms` endpoint `/fakultas` |

**Contoh Request:**

```
GET /api/prodifakultas?kodefakultas=FT
```

---

### 8. LIST PEGAWAI

| Properti      | Nilai                                                             |
| ------------- | ----------------------------------------------------------------- |
| Method        | `GET`                                                             |
| URL           | `http://sains.universitaspahlawan.ac.id/api/listpegawai?page={n}` |
| Auth Required | ✅ Ya (Bearer Token)                                              |

**Parameter Query:**

| Parameter | Tipe    | Wajib | Default | Keterangan         |
| --------- | ------- | ----- | ------- | ------------------ |
| `page`    | integer | ✅ Ya | `1`     | Nomor halaman data |

**Contoh Request:**

```
GET /api/listpegawai?page=1
```

---

### 9. LIST DOSEN

| Properti      | Nilai                                                           |
| ------------- | --------------------------------------------------------------- |
| Method        | `GET`                                                           |
| URL           | `http://sains.universitaspahlawan.ac.id/api/listdosen?page={n}` |
| Auth Required | ✅ Ya (Bearer Token)                                            |

**Parameter Query:**

| Parameter | Tipe    | Wajib | Default | Keterangan         |
| --------- | ------- | ----- | ------- | ------------------ |
| `page`    | integer | ✅ Ya | `1`     | Nomor halaman data |

**Contoh Request:**

```
GET /api/listdosen?page=1
```

---

### 10. LIST MAHASISWA

| Properti      | Nilai                                                      |
| ------------- | ---------------------------------------------------------- |
| Method        | `GET`                                                      |
| URL           | `http://sains.universitaspahlawan.ac.id/api/listmahasiswa` |
| Auth Required | ✅ Ya (Bearer Token)                                       |

Endpoint ini mendukung **3 mode pencarian** melalui kombinasi parameter query:

#### Mode A — Semua Mahasiswa (Paginasi)

```
GET /api/listmahasiswa?page=1
```

| Parameter | Tipe    | Keterangan         |
| --------- | ------- | ------------------ |
| `page`    | integer | Nomor halaman data |

#### Mode B — Filter Berdasarkan Angkatan

```
GET /api/listmahasiswa?angkatan=2024&page=2
```

| Parameter  | Tipe    | Keterangan                                      |
| ---------- | ------- | ----------------------------------------------- |
| `angkatan` | integer | Tahun angkatan (contoh: `2024`, `2023`, `2022`) |
| `page`     | integer | Nomor halaman data                              |

#### Mode C — Cari Berdasarkan NIM

```
GET /api/listmahasiswa?nim={username}
```

| Parameter | Tipe   | Keterangan                                      |
| --------- | ------ | ----------------------------------------------- |
| `nim`     | string | NIM mahasiswa yang dicari (bisa partial search) |

---

## 🔄 ALUR INTEGRASI LENGKAP (INTEGRATION FLOW)

> Gunakan diagram alur berikut sebagai panduan implementasi dari awal hingga selesai.

```
┌─────────────────────────────────────────────────────────┐
│                      MULAI LOGIN                        │
└─────────────────────────┬───────────────────────────────┘
                          │
                          ▼
              POST /api/login
              { username, password }
                          │
                          ▼
               Simpan: token, role, username
                          │
              ┌───────────┴────────────┐
              │                        │
        role = "mahasiswa"        role = "dosen"        role = "pegawai"
              │                        │                       │
              ▼                        ▼                       ▼
  GET /api/mahasiswa         GET /api/dosen          GET /api/pegawai
  ?username={username}       ?username={username}    ?username={username}
              │                        │                       │
              └───────────┬────────────┘                       │
                          │◄──────────────────────────────────┘
                          ▼
              Data profil lengkap tersedia
                          │
                          ▼
        (Opsional) Akses Master Data:
        GET /api/fakultas
        GET /api/prodi
        GET /api/prodifakultas?kodefakultas={kode}
        GET /api/listmahasiswa?page=1
        GET /api/listdosen?page=1
        GET /api/listpegawai?page=1
```

---

## 🛠️ PANDUAN IMPLEMENTASI UNTUK AI

### Cara Mengirim Bearer Token

```javascript
// JavaScript / Fetch API
const response = await fetch(
    "https://sains.universitaspahlawan.ac.id/api/fakultas",
    {
        method: "GET",
        headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "application/json",
        },
    },
);
```

```php
// PHP / Laravel Http Client
$response = Http::withToken($token)
    ->get('https://sains.universitaspahlawan.ac.id/api/fakultas');
```

### Cara Menangani Respons Berdasarkan Role

```php
// Setelah login berhasil
$role     = $loginResponse['role'];
$username = $loginResponse['username'];
$token    = $loginResponse['token'];

$profileUrl = match($role) {
    'mahasiswa' => "/api/mahasiswa?username={$username}",
    'dosen'     => "/api/dosen?username={$username}",
    'pegawai'   => "/api/pegawai?username={$username}",
    default     => throw new \Exception("Role tidak dikenal: {$role}"),
};

$profile = Http::withToken($token)->get($baseUrl . $profileUrl)->json();
```

### Cara Mendapatkan Jenjang Program Studi

```php
// Gunakan mapping jenjang untuk menampilkan label yang benar
function getJenjang(string $idSms): string {
    $mapping = [
        '86122' => 'S2',
        '46201' => 'S1',
        // ... (lihat mapping lengkap di bagian Endpoint /prodi)
        '15401' => 'D3',
        '14401' => 'D3',
    ];

    return $mapping[$idSms] ?? 'Tidak Diketahui';
}
```

---

## ⚠️ CATATAN PENTING & KNOWN ISSUES

| Issue                            | Keterangan                                                                                                  |
| -------------------------------- | ----------------------------------------------------------------------------------------------------------- |
| Typo field `fakutlas`            | Endpoint `/dosen` mengembalikan `fakutlas` bukan `fakultas` — baca key yang salah tulis ini                 |
| Typo URL dosen                   | URL asli tertulis `?username{username}` (tanpa `=`) — implementasi harus menggunakan `?username={username}` |
| Field `null` di profil mahasiswa | `semester`, `status`, `sks` bisa bernilai `null` — tangani dengan null check                                |
| Field `devisi` kosong            | Field `devisi` di profil pegawai bisa berupa string kosong `""` — bukan `null`                              |
| HTTP vs HTTPS                    | Beberapa endpoint menggunakan `http://` (bukan `https://`) — sesuaikan dengan konfigurasi server            |
| Token JWT ada masa berlaku (exp) | Token memiliki waktu kedaluwarsa — implementasi harus menangani token expired dan melakukan re-login        |

---

## 📝 RINGKASAN SEMUA ENDPOINT

| No  | Method | Endpoint                                   | Auth | Keterangan                      |
| --- | ------ | ------------------------------------------ | ---- | ------------------------------- |
| 1   | POST   | `/api/login`                               | ❌   | Login dan dapatkan JWT Token    |
| 2   | GET    | `/api/mahasiswa?username={nim}`            | ✅   | Profil mahasiswa                |
| 3   | GET    | `/api/dosen?username={nidn}`               | ✅   | Profil dosen                    |
| 4   | GET    | `/api/pegawai?username={nip}`              | ✅   | Profil pegawai                  |
| 5   | GET    | `/api/fakultas`                            | ✅   | Daftar semua fakultas           |
| 6   | GET    | `/api/prodi`                               | ✅   | Daftar semua program studi      |
| 7   | GET    | `/api/prodifakultas?kodefakultas={k}`      | ✅   | Prodi berdasarkan kode fakultas |
| 8   | GET    | `/api/listpegawai?page={n}`                | ✅   | List pegawai dengan paginasi    |
| 9   | GET    | `/api/listdosen?page={n}`                  | ✅   | List dosen dengan paginasi      |
| 10  | GET    | `/api/listmahasiswa?page={n}`              | ✅   | List mahasiswa dengan paginasi  |
| 11  | GET    | `/api/listmahasiswa?angkatan={t}&page={n}` | ✅   | List mahasiswa per angkatan     |
| 12  | GET    | `/api/listmahasiswa?nim={nim}`             | ✅   | Cari mahasiswa berdasarkan NIM  |

---

_# AKHIR FILE — API_UNIVERSITAS_PAHLAWAN.md_
