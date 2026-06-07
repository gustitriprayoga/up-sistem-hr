# 🎭 Face Recognition & Dual-Mode Presensi Plan

Dokumen ini merinci teknis implementasi sistem presensi wajah yang baru saja diselesaikan.

## 1. Arsitektur Sistem

Sistem menggunakan pendekatan **Hybrid Biometric Verification**:
- **Client-Side Processing**: Ekstraksi fitur wajah (descriptors) dilakukan di browser menggunakan `face-api.js` (TensorFlow.js) untuk efisiensi server.
- **Reference Comparison**: Wajah hasil capture dibandingkan dengan 5 foto enrollment referensi yang tersimpan di storage.
- **Server-Side Validation**: Hasil pencocokan dikirim ke Livewire dengan guard keamanan ganda.

## 2. Fitur Utama

### 📸 Smart Capture & Matching
- Mendukung multi-angle enrollment (Front, Left, Right, Up, Down).
- Kalkulasi kemiripan menggunakan **Euclidean Distance**.
- Threshold kemiripan yang dapat dikonfigurasi admin (Default 0.6).
- Fallback ke **CPU Backend** jika perangkat user tidak mendukung WebGL.

### 🗺️ Geo-Fencing Integration
- Tetap mewajibkan koordinat GPS yang valid.
- Validasi jarak terhadap lokasi absensi terdaftar (Multi-location support).
- Mencegah manipulasi lokasi (`0,0` check & accuracy validation).

### ⚙️ Dual-Mode Policy
Admin dapat menentukan kebijakan presensi institusi melalui database:
- `manual`: Menggunakan Selfie + GPS (Sistem Lama).
- `face`: Menggunakan Verifikasi Wajah + GPS (Sistem Baru).

## 3. Komponen Teknis

| Komponen | Deskripsi |
|----------|-----------|
| `FacePresensi.php` | Backend Livewire untuk logika clock-in/out & validasi GPS. |
| `face-presensi.blade.php` | Frontend UI untuk camera stream & AI matching. |
| `face-api.min.js` | Library inti pengenalan wajah. |
| `sw.js` | Service Worker untuk penanganan cache & bypass storage. |

## 4. Keamanan

1. **Anti-Bypass Guard**: Server menolak data jika flag `face_verified` belum di-set melalui proses matching AI yang valid.
2. **Secure Context**: Kamera hanya aktif di localhost atau HTTPS.
3. **Storage Privacy**: Foto enrollment disimpan di direktori privat yang dilindungi symlink.

## 5. Roadmap Selanjutnya

- [ ] **Liveness Detection**: Deteksi kedipan mata untuk mencegah spoofing foto.
- [ ] **Audit Trail Dashboard**: UI admin untuk membandingkan foto capture absen vs foto enrollment secara visual.
- [ ] **Email Alerts**: Notifikasi jika ada kegagalan verifikasi wajah berulang pada akun tertentu.
