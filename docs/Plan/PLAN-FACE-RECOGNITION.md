# 🎭 PLAN: Face Recognition untuk Modul Presensi

> Implementasi Face Recognition untuk meningkatkan keamanan dan kemudahan absensi pegawai
> **Status:** 📋 Planning Phase
> **Target Module:** PLAN-07 (Presensi & Jadwal)
> **Constraint:** CPanel Shared Hosting

**Created:** 6 Juni 2026, 00:14 WIB  
**Last Updated:** 6 Juni 2026, 00:14 WIB

---

## 📋 Table of Contents

1. [Overview](#overview)
2. [Business Value](#business-value)
3. [Architecture Options](#architecture-options)
4. [Recommended Solution](#recommended-solution)
5. [Technical Requirements](#technical-requirements)
6. [Database Schema](#database-schema)
7. [Implementation Plan](#implementation-plan)
8. [Security & Privacy](#security--privacy)
9. [Deployment Strategy](#deployment-strategy)
10. [Cost Analysis](#cost-analysis)
11. [Timeline & Phases](#timeline--phases)
12. [References](#references)

---

## 🎯 Overview

### What is Face Recognition Attendance?

Sistem absensi yang menggunakan teknologi pengenalan wajah (facial recognition) untuk mengidentifikasi dan memverifikasi identitas pegawai saat melakukan presensi.

### Goals

- ✅ Meningkatkan keamanan absensi (anti-fraud, anti-buddy punching)
- ✅ Mempercepat proses absensi (touchless, seamless)
- ✅ Modernisasi sistem HR dengan teknologi biometric
- ✅ Mengurangi manipulasi data kehadiran
- ✅ User experience yang lebih baik

### Key Features

1. **Face Enrollment** - Pegawai mendaftar wajah mereka sekali
2. **Face Recognition Attendance** - Absensi dengan scan wajah
3. **Liveness Detection** - Deteksi wajah hidup (bukan foto/video)
4. **Confidence Scoring** - Skor kepercayaan pengenalan (0-100%)
5. **Fallback Methods** - Tetap support metode lain jika gagal
6. **Privacy Compliant** - Sesuai UU PDP Indonesia

---

## 💼 Business Value

### Benefits

| Benefit | Impact | Description |
|---------|--------|-------------|
| **Anti-Fraud** | HIGH | Tidak bisa fake photo atau buddy punching |
| **Speed** | MEDIUM | Absensi lebih cepat (~2-3 detik) |
| **Hygiene** | MEDIUM | Touchless, no fingerprint sensor |
| **Modern Image** | HIGH | Meningkatkan citra institusi |
| **Audit Trail** | HIGH | Photo evidence untuk setiap absensi |
| **Cost Saving** | LOW-MEDIUM | Reduce hardware (no fingerprint reader) |

### Use Cases

1. **Daily Attendance** - Absensi harian masuk/keluar
2. **Meeting Check-in** - Presensi meeting/rapat
3. **Event Registration** - Daftar hadir acara kampus
4. **Access Control** - (Future) Kontrol akses ruangan

---

## ⚠️ CPanel Shared Hosting Constraint & Solution

### Masalah dengan CPanel Shared Hosting

**Apa yang TIDAK BISA dilakukan di CPanel Shared Hosting:**

```
❌ Install Python libraries (face_recognition, dlib, OpenCV)
❌ Run persistent background services/processes
❌ Execute Python scripts sebagai daemon
❌ Install system dependencies (cmake, boost, dll)
❌ Root/sudo access untuk custom setup
❌ Custom port forwarding
❌ Run non-PHP applications permanently
```

**Kenapa Face Recognition biasanya butuh Python:**
- Library terbaik (face_recognition, DeepFace) berbasis Python
- Memerlukan heavy computation (CPU/GPU intensive)
- Butuh dependencies system-level (dlib, cmake)
- Tidak bisa langsung jalan di shared hosting

---

### ✅ SOLUSI: Pisahkan Processing dari Hosting

**Strategi yang Digunakan:**

#### **Pendekatan 1: Client-Side Processing (JavaScript)** ⭐ RECOMMENDED

**Konsep:**
```
Semua face recognition processing → Browser (Client)
Laravel di CPanel → Hanya terima hasil + simpan data
```

**Arsitektur:**
```
┌─────────────────────────┐
│   USER's BROWSER        │  ← All face processing happens here
│                         │
│  1. Load face-api.js    │  (TensorFlow.js models)
│  2. Access camera       │  (getUserMedia API)
│  3. Detect face         │  (Client-side AI)
│  4. Extract descriptor  │  (128 numbers)
│  5. Compare with saved  │  (Euclidean distance)
│  6. Calculate score     │  (0-100%)
│                         │
│  If match → Send to ↓   │
└─────────────────────────┘
            ↓ HTTPS
┌─────────────────────────┐
│   CPANEL SERVER         │  ← Simple PHP + MySQL only
│   (Laravel)             │
│                         │
│  1. Receive data:       │
│     - face_descriptor   │  (JSON array, just text)
│     - photo (base64)    │  (string)
│     - confidence_score  │  (number)
│                         │
│  2. Validate:           │
│     - Check timestamp   │  (PHP)
│     - Check GPS         │  (PHP)
│     - Rate limiting     │  (PHP)
│                         │
│  3. Store:              │
│     - Save to MySQL     │  (TEXT column)
│     - Save photo file   │  (storage/)
│                         │
└─────────────────────────┘
```

**Yang Dibutuhkan di CPanel:**
```
✓ PHP 8.1+ (sudah ada)
✓ MySQL (sudah ada)
✓ Storage untuk foto (sudah ada)
✓ HTTPS/SSL (gratis dari Let's Encrypt)

TIDAK PERLU:
✗ Python
✗ Face recognition libraries
✗ OpenCV
✗ GPU
✗ Background services
```

**Laravel di CPanel HANYA perlu:**
```php
// Terima data dari browser
$request->validate([
    'face_descriptor' => 'required|array', // array of 128 floats
    'confidence' => 'required|numeric',
    'photo' => 'required|string', // base64
]);

// Simpan ke database (TEXT column)
$user->face_descriptor = json_encode($request->face_descriptor);
$user->save();

// Simpan foto
Storage::put("faces/{$user->id}/attendance.jpg", base64_decode($request->photo));

// Create presensi record
Presensi::create([
    'user_id' => $user->id,
    'metode' => 'face_recognition',
    'face_confidence' => $request->confidence,
]);
```

**Kenapa Ini Works di CPanel:**
- ✅ Laravel hanya jadi "storage" - simpan data
- ✅ Tidak perlu processing heavy di server
- ✅ Semua AI processing di browser user
- ✅ MySQL TEXT column cukup untuk simpan descriptor
- ✅ Standard PHP file upload untuk foto

---

#### **Pendekatan 2: External Python API** (Optional, untuk akurasi lebih tinggi)

**Konsep:**
```
Python API → Host TERPISAH (bukan di CPanel)
Laravel di CPanel → Call API external via HTTP
```

**Arsitektur:**
```
Browser              CPanel Server          External Python API
┌──────────┐        ┌──────────────┐       ┌─────────────────┐
│ Capture  │        │              │       │                 │
│ Photo    │───────→│  Laravel     │──────→│  Railway.app    │
│          │        │              │ HTTP  │  or VPS         │
│          │        │  - Receive   │       │                 │
│          │        │  - Forward   │       │  - face_recog   │
│          │        │  - Store     │←──────│  - Compare      │
└──────────┘        │              │ JSON  │  - Return score │
                    └──────────────┘       └─────────────────┘
                    
                    MySQL (CPanel)         Hosted at:
                    - Store result         - Railway.app (FREE)
                                          - Render.com (FREE)
                                          - VPS ($5/mo)
```

**Laravel di CPanel:**
```php
// Forward ke Python API
$response = Http::post('https://face-api.railway.app/verify', [
    'photo' => $request->photo,
    'user_id' => $user->id,
]);

// Terima hasil
$confidence = $response->json('confidence');

// Simpan seperti biasa
Presensi::create([
    'user_id' => $user->id,
    'metode' => 'face_recognition',
    'face_confidence' => $confidence,
]);
```

**Python API (Hosted Separately):**
```python
# Jalan di Railway.app / Render.com / VPS
# BUKAN di CPanel!

from flask import Flask, request, jsonify
import face_recognition

app = Flask(__name__)

@app.route('/verify', methods=['POST'])
def verify_face():
    photo = request.json['photo']
    user_id = request.json['user_id']
    
    # Load stored face encoding from database
    stored_encoding = get_user_encoding(user_id)
    
    # Process uploaded photo
    uploaded_encoding = face_recognition.face_encodings(photo)[0]
    
    # Compare
    distance = face_recognition.face_distance([stored_encoding], uploaded_encoding)
    confidence = (1 - distance[0]) * 100
    
    return jsonify({'confidence': confidence})
```

**CPanel TIDAK perlu tahu tentang Python:**
- ✅ Python jalan di server lain
- ✅ Laravel hanya HTTP client (call API)
- ✅ Hosting Python bisa gratis (Railway.app)
- ✅ CPanel tetap cuma PHP standard

---

### 📊 Perbandingan Solusi untuk CPanel

| Aspek | JavaScript (Client) | Python API (External) |
|-------|--------------------|-----------------------|
| **Kompatibilitas CPanel** | ✅ 100% Compatible | ✅ Compatible (via API call) |
| **Setup di CPanel** | ✅ Zero setup | ✅ Zero setup |
| **Additional Infrastructure** | ❌ Tidak perlu | ⚠️ Perlu host Python terpisah |
| **Cost** | ✅ Rp 0 | ✅ Rp 0 (Railway free) |
| **Akurasi** | ⚠️ 85-90% | ✅ 95-98% |
| **Processing Location** | Client browser | External server |
| **Dependency** | Browser only | Internet + API uptime |
| **Laravel Changes** | Minimal | Minimal (+ HTTP client) |

**Kesimpulan:**
```
✅ KEDUA SOLUSI BEKERJA DENGAN CPANEL

Opsi 1 (JavaScript):
- Termudah, tercepat, termurah
- Laravel di CPanel hanya simpan data
- Tidak butuh infrastruktur tambahan

Opsi 2 (Python External):
- Lebih akurat
- Laravel di CPanel tetap simple
- Python host di tempat lain (gratis)

Recommended: Start dengan Opsi 1, upgrade ke Opsi 2 jika perlu
```

---

## 🏗️ Architecture Options

### Option A: Pure JavaScript (face-api.js) ⭐ RECOMMENDED

**Technology Stack:**
```
Frontend: face-api.js (TensorFlow.js)
Backend: Laravel 13 (existing)
Database: MySQL (existing)
Hosting: CPanel Shared Hosting ✅
```

**Architecture Diagram:**
```
┌─────────────────────────────────────────────────────┐
│                   BROWSER (Client)                  │
├─────────────────────────────────────────────────────┤
│  Camera Access (getUserMedia)                       │
│  ↓                                                   │
│  face-api.js                                         │
│  ├─ Load models (TinyFaceDetector, FaceLandmark)   │
│  ├─ Detect face in video stream                     │
│  ├─ Extract 128D face descriptor                    │
│  ├─ Compare with stored descriptor                  │
│  └─ Calculate similarity score                       │
│  ↓                                                   │
│  If match > 80% → Capture photo → Send to server   │
└─────────────────────────────────────────────────────┘
                         ↓ HTTPS POST
┌─────────────────────────────────────────────────────┐
│              CPANEL SERVER (Laravel)                │
├─────────────────────────────────────────────────────┤
│  Receive:                                           │
│  - face_descriptor (128D array)                     │
│  - photo (base64)                                   │
│  - confidence_score                                  │
│  - timestamp, GPS, device info                      │
│  ↓                                                   │
│  Validate & Store:                                  │
│  - Save photo to storage/faces/                     │
│  - Create presensi record                           │
│  - Log attempt                                       │
└─────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────┐
│                  MySQL Database                     │
├─────────────────────────────────────────────────────┤
│  user_details:                                      │
│  - face_descriptor (TEXT)                           │
│  - face_enrolled_at (TIMESTAMP)                     │
│                                                      │
│  presensi:                                           │
│  - metode = 'face_recognition'                      │
│  - face_confidence (DECIMAL)                        │
│  - foto_masuk (path)                                │
└─────────────────────────────────────────────────────┘
```

**Pros:**
- ✅ 100% compatible dengan CPanel shared hosting
- ✅ No additional infrastructure needed
- ✅ Zero extra cost
- ✅ Fast implementation (1-2 hari)
- ✅ Works offline (models cached in browser)
- ✅ No dependency on external services

**Cons:**
- ⚠️ Client-side processing (device-dependent)
- ⚠️ Accuracy ~85-90% (good, not excellent)
- ⚠️ Dapat di-bypass jika user technical (mitigasi: server validation)
- ⚠️ Requires modern browser & decent device

**Mitigasi Cons:**
- Server-side validation (timestamp, GPS, device fingerprint)
- Liveness detection (require blink, head movement)
- Audit logging semua attempts
- Rate limiting
- Multi-factor check (face + GPS + time window)

---

### Option B: External Python API ⭐⭐ HIGHEST ACCURACY

**Technology Stack:**
```
Frontend: Simple camera capture
Backend Primary: Laravel 13 (CPanel)
Backend Secondary: Python API (Railway.app/VPS)
Models: face_recognition / DeepFace
Database: MySQL (CPanel)
```

**Architecture Diagram:**
```
┌──────────────┐     ┌────────────────┐     ┌──────────────────┐
│   BROWSER    │────→│ LARAVEL        │────→│  PYTHON API      │
│              │     │ (CPanel)       │     │  (Railway.app)   │
│ - Capture    │     │ - Receive      │     │                  │
│   photo      │     │ - Forward to   │     │ - face_recog lib │
│ - Show UI    │     │   Python API   │     │ - Process image  │
│              │     │ - Get result   │     │ - Match face     │
│              │     │ - Store data   │     │ - Return score   │
└──────────────┘     └────────────────┘     └──────────────────┘
                            ↓                         ↑
                     ┌────────────┐                  │
                     │   MySQL    │                  │
                     │  (CPanel)  │                  │
                     └────────────┘                  │
                                                      │
                     Hosted Options:                 │
                     1. Railway.app (FREE)  ←────────┘
                     2. Render.com (FREE)
                     3. VPS ($5/mo)
```

**Pros:**
- ✅ Akurasi SANGAT TINGGI (95-98%)
- ✅ Server-side = lebih secure
- ✅ Tidak tergantung device user
- ✅ Dapat hosting gratis (Railway.app)
- ✅ Laravel di CPanel tetap bisa

**Cons:**
- ⚠️ Lebih kompleks (2 backend)
- ⚠️ Dependency ke external service
- ⚠️ Network latency (+500ms-1s)
- ⚠️ Perlu maintain 2 sistem

**Hosting Python API:**

**Railway.app (RECOMMENDED - FREE):**
```yaml
Free Tier:
- 500 hours/month execution
- 512MB RAM
- 1GB storage
- HTTPS included
- Auto-deploy from GitHub

Estimated usage:
- 1 recognition = ~500ms
- 100 pegawai x 2x/day = 200 requests/day
- 200 x 0.5s = 100s/day = 50 minutes/month
- Well within free tier! ✅
```

---

### Option C: Hybrid (Best of Both) ⭐⭐⭐ RECOMMENDED LONG-TERM

**Strategy:**
```
Phase 1: JavaScript (face-api.js)
- Quick deployment
- Validate feature usage
- Get user feedback

Phase 2: Add Python API (optional upgrade)
- Deploy Python API to Railway.app
- Use Python for critical checks
- JavaScript as fallback
```

**Decision Logic:**
```javascript
// Client-side
const confidenceJs = await faceapi.match(descriptor);

if (confidenceJs > 0.85) {
  // High confidence - langsung submit
  submitAttendance(descriptor, confidenceJs);
} else if (confidenceJs > 0.70) {
  // Medium confidence - verify dengan Python API
  const confidencePy = await verifyWithPython(photo);
  if (confidencePy > 0.80) {
    submitAttendance(descriptor, confidencePy);
  } else {
    showError("Wajah tidak dikenali");
  }
} else {
  // Low confidence - reject
  showError("Wajah tidak dikenali, coba lagi");
}
```

---

## 💻 Technical Requirements

### Frontend Requirements

**Browser Support:**
```
Minimum:
- Chrome 76+ (July 2019)
- Firefox 68+ (July 2019)
- Safari 12+ (Sept 2018)
- Edge 79+ (Jan 2020)

Required APIs:
- getUserMedia (camera access)
- WebRTC
- Canvas API
- LocalStorage (for model caching)
```

**Libraries:**
```javascript
face-api.js: v0.22.2+
- Size: ~200KB (minified)
- Dependencies: TensorFlow.js (auto-loaded)

Models (total ~10-15MB, downloaded once):
- tiny_face_detector_model: ~200KB
- face_landmark_68_model: ~350KB
- face_recognition_model: ~6MB
- ssd_mobilenetv1_model: ~5MB (optional, better detection)

Loading strategy:
- Load from CDN (jsDelivr) OR
- Host locally in /public/models/
```

**Device Requirements:**
```
Minimal:
- Camera: VGA 640x480
- RAM: 2GB
- CPU: Dual-core 1.5GHz+
- Internet: 1Mbps (first load only)

Recommended:
- Camera: HD 720p+
- RAM: 4GB+
- CPU: Quad-core 2GHz+
- Good lighting conditions
```

---

### Backend Requirements (Laravel)

**PHP:**
```
PHP 8.1+ (current: Laravel 13 requirement)
Extensions needed (already in CPanel):
- GD or Imagick (image processing)
- JSON
- OpenSSL (encryption)
```

**Storage:**
```
/storage/faces/
  {user_id}/
    enrollment/
      face_1.jpg (~50KB each)
      face_2.jpg
      face_3.jpg
    attendance/
      2026-06-06_07-30-15.jpg
      2026-06-06_17-00-42.jpg
      ...

Estimated storage per year:
- 100 pegawai
- 3 enrollment photos = 15MB
- 2 attendance/day x 250 days = 50,000 photos = ~2.5GB
- Total: ~3GB/year
```

**Database:**
```sql
-- Additional storage needed
Face descriptors: 128 floats x 8 bytes = ~1KB per person
100 pegawai = ~100KB (negligible)

Attendance photos paths: ~100 bytes per record
50,000 records/year = ~5MB metadata

Total DB overhead: ~5MB/year (minimal)
```

---

## 🗄️ Database Schema

### Migration: Add Face Recognition Support

```php
<?php
// database/migrations/2026_06_06_001500_add_face_recognition_to_user_details.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_details', function (Blueprint $table) {
            // Face descriptor (128D array in JSON format)
            $table->text('face_descriptor')->nullable()
                  ->comment('128-dimensional face encoding as JSON array');
            
            // Enrollment metadata
            $table->timestamp('face_enrolled_at')->nullable()
                  ->comment('When user completed face enrollment');
            
            $table->boolean('face_recognition_enabled')->default(false)
                  ->comment('Whether user has enabled face recognition');
            
            // Privacy consent
            $table->boolean('face_recognition_consent')->default(false)
                  ->comment('User consent for biometric data processing');
            
            $table->timestamp('face_consent_at')->nullable()
                  ->comment('When user gave consent');
            
            // Enrollment photos count
            $table->integer('face_enrollment_photos')->default(0)
                  ->comment('Number of enrollment photos taken');
        });

        // Update presensi table
        Schema::table('presensi', function (Blueprint $table) {
            // Add face_recognition to metode enum
            DB::statement("ALTER TABLE presensi MODIFY COLUMN metode ENUM('fingerprint', 'rfid', 'face_recognition', 'manual', 'mobile') DEFAULT 'manual'");
            
            // Confidence score (0-100)
            $table->decimal('face_confidence', 5, 2)->nullable()
                  ->comment('Face recognition confidence score (0-100)');
            
            // Face matching metadata
            $table->json('face_metadata')->nullable()
                  ->comment('Additional face recognition metadata (descriptor distance, etc)');
        });
    }

    public function down(): void
    {
        Schema::table('user_details', function (Blueprint $table) {
            $table->dropColumn([
                'face_descriptor',
                'face_enrolled_at',
                'face_recognition_enabled',
                'face_recognition_consent',
                'face_consent_at',
                'face_enrollment_photos'
            ]);
        });

        Schema::table('presensi', function (Blueprint $table) {
            DB::statement("ALTER TABLE presensi MODIFY COLUMN metode ENUM('fingerprint', 'rfid', 'manual', 'mobile') DEFAULT 'manual'");
            
            $table->dropColumn([
                'face_confidence',
                'face_metadata'
            ]);
        });
    }
};
```

### Model Updates

```php
<?php
// app/Models/UserDetail.php

class UserDetail extends Model
{
    protected $fillable = [
        // ... existing fields ...
        'face_descriptor',
        'face_enrolled_at',
        'face_recognition_enabled',
        'face_recognition_consent',
        'face_consent_at',
        'face_enrollment_photos',
    ];

    protected $casts = [
        'face_descriptor' => 'array', // Auto JSON decode/encode
        'face_enrolled_at' => 'datetime',
        'face_consent_at' => 'datetime',
        'face_recognition_enabled' => 'boolean',
        'face_recognition_consent' => 'boolean',
    ];

    /**
     * Check if user has enrolled face
     */
    public function hasFaceEnrolled(): bool
    {
        return $this->face_recognition_enabled 
            && !empty($this->face_descriptor)
            && $this->face_recognition_consent;
    }

    /**
     * Get face enrollment status
     */
    public function getFaceEnrollmentStatus(): string
    {
        if (!$this->face_recognition_consent) {
            return 'not_consented';
        }
        
        if (empty($this->face_descriptor)) {
            return 'not_enrolled';
        }
        
        if (!$this->face_recognition_enabled) {
            return 'disabled';
        }
        
        return 'active';
    }
}
```

---

## 📝 Implementation Plan

### Phase 1: Foundation (Day 1-2)

**Backend Setup:**
```
✓ Run migration (add face columns)
✓ Create FaceRecognitionService
✓ Create enrollment endpoint
✓ Create verification endpoint
✓ Setup storage structure
✓ Add validation rules
```

**Frontend Assets:**
```
✓ Download/host face-api.js models
✓ Create FaceRecognition.js utility
✓ Test camera access
✓ Test face detection
```

---

### Phase 2: Enrollment Flow (Day 2-3)

**Pages to Create:**

**1. Consent Page (`/profil/face-recognition/consent`)**
```
- Explain biometric data usage
- Privacy policy link
- Checkbox consent
- Accept/Decline buttons
```

**2. Enrollment Page (`/profil/face-recognition/enroll`)**
```
- Camera preview
- Face detection overlay (box around face)
- Instructions (look straight, turn left, turn right)
- Capture 3 photos from different angles
- Progress indicator
- Submit enrollment
```

**Livewire Component:**
```php
app/Livewire/Dashboard/Profil/FaceEnrollment.php
resources/views/livewire/dashboard/profil/face-enrollment.blade.php
```

**JavaScript:**
```javascript
resources/js/face-recognition.js
  - loadModels()
  - detectFace()
  - captureFaceDescriptor()
  - enrollFace()
```

---

### Phase 3: Attendance Flow (Day 3-4)

**Update Existing Presensi Page:**
```
- Add "Face Recognition" tab/button
- Camera modal
- Real-time face detection
- Match feedback (loading → success/fail)
- Submit attendance
```

**Flow:**
```
1. User opens Presensi page
2. Click "Absen dengan Wajah"
3. Camera modal opens
4. face-api.js loads models (cached)
5. Real-time detection shows box around face
6. User clicks "Scan Wajah Saya"
7. System:
   a. Capture current frame
   b. Extract 128D descriptor
   c. Load user's stored descriptor from server
   d. Calculate Euclidean distance
   e. If distance < 0.6 → Match! (confidence = 1 - distance)
   f. Show success animation
   g. Capture photo
   h. Submit to Laravel
8. Laravel:
   a. Validate confidence score
   b. Check GPS (if enabled)
   c. Check time window
   d. Save photo
   e. Create presensi record
   f. Return success
9. Show success message to user
```

**Livewire Component:**
```php
app/Livewire/Dashboard/Presensi/FaceAttendance.php
resources/views/livewire/dashboard/presensi/face-attendance.blade.php
```

---

### Phase 4: Admin Features (Day 4-5)

**Admin Dashboard for Face Recognition:**

**1. Face Enrollment Status Page**
```
Table showing:
- Pegawai Name
- Face Status (Enrolled/Not Enrolled/Disabled)
- Enrollment Date
- Last Used
- Actions (View Photos, Reset, Disable)
```

**2. Face Recognition Logs**
```
Table showing:
- Timestamp
- Pegawai
- Action (Enrollment/Attendance)
- Result (Success/Failed)
- Confidence Score
- Photo Preview
```

**3. Settings Page**
```
Configuration:
- Minimum confidence threshold (default: 80%)
- Enable liveness detection (on/off)
- Require GPS verification (on/off)
- Max enrollment attempts
- Photo retention period
```

**Livewire Components:**
```php
app/Livewire/Dashboard/Admin/FaceRecognition/
  - StatusOverview.php
  - EnrollmentLogs.php
  - Settings.php
```

---

### Phase 5: Security Enhancements (Day 5-6)

**Liveness Detection:**
```javascript
// Require user action to prove real person
- Random challenge: "Blink" or "Turn head left" or "Smile"
- Detect eye blink using facial landmarks
- Detect head pose change
- Prevent static photo attack
```

**Server-side Validation:**
```php
// app/Services/FaceRecognitionService.php

public function validateAttendance($data): bool
{
    // 1. Check confidence score
    if ($data['confidence'] < config('face.min_confidence')) {
        return false;
    }
    
    // 2. Check timestamp (not too old)
    if (Carbon::parse($data['timestamp'])->diffInMinutes(now()) > 5) {
        throw new Exception('Request expired');
    }
    
    // 3. Check GPS if enabled
    if (config('face.require_gps')) {
        if (!$this->validateLocation($data['gps'])) {
            throw new Exception('Location not valid');
        }
    }
    
    // 4. Rate limiting (max 1 attempt per minute)
    if ($this->recentAttempt($data['user_id'])) {
        throw new Exception('Too many attempts');
    }
    
    // 5. Device fingerprint check (optional)
    // Prevent replay attacks
    
    return true;
}
```

**Encryption:**
```php
// Encrypt face descriptors before storing
$encrypted = Crypt::encryptString(json_encode($descriptor));
DB::table('user_details')->update(['face_descriptor' => $encrypted]);

// Decrypt when needed
$descriptor = json_decode(Crypt::decryptString($encrypted));
```

---

## 🔐 Security & Privacy

### Data Protection

**What We Store:**
```
✓ Face Descriptor (128D mathematical representation)
  - NOT the actual photo (just numbers)
  - Cannot reverse engineer back to photo
  - Encrypted in database
  
✓ Enrollment Photos (optional)
  - Stored securely in private storage
  - Access controlled
  - Can be deleted by user
  
✓ Attendance Photos
  - Evidence for audit
  - Retention policy (e.g., 1 year)
  - Auto-delete after retention period
```

**What We DON'T Store:**
```
✗ Biometric data in plain text
✗ Face photos from failed attempts (privacy)
✗ Permanent video recordings
✗ Face data shared to third parties
```

### Legal Compliance (Indonesia)

**UU PDP (Undang-Undang Perlindungan Data Pribadi):**

**Requirements:**
```
1. Informed Consent ✅
   - Explain apa data yang dikumpulkan
   - Explain untuk apa digunakan
   - Explain berapa lama disimpan
   - User HARUS explicitly consent

2. Right to Access ✅
   - User bisa lihat data mereka
   - User bisa download data mereka

3. Right to be Forgotten ✅
   - User bisa hapus data biometric kapan saja
   - System harus benar-benar hapus (hard delete)

4. Data Security ✅
   - Encryption at rest
   - Encryption in transit (HTTPS)
   - Access control

5. Transparency ✅
   - Privacy policy jelas
   - Terms of service
   - Data usage notification
```

**Implementation:**
```php
// Consent flow
Route::get('/face-recognition/privacy-policy');
Route::get('/face-recognition/consent');
Route::post('/face-recognition/accept-consent');

// User rights
Route::get('/face-recognition/my-data'); // View data
Route::get('/face-recognition/download-data'); // Download
Route::delete('/face-recognition/delete-data'); // Hard delete
```

### Security Best Practices

**1. HTTPS Required:**
```
✓ Camera access ONLY works on HTTPS
✓ CPanel provides free SSL (Let's Encrypt)
✓ Force HTTPS in .env: FORCE_HTTPS=true
```

**2. Rate Limiting:**
```php
// Prevent brute force attacks
Route::middleware(['throttle:5,1'])->group(function () {
    Route::post('/attendance/face-recognition');
});

// 5 attempts per minute
```

**3. Input Validation:**
```php
// Validate all inputs
$request->validate([
    'face_descriptor' => 'required|array|size:128',
    'confidence' => 'required|numeric|min:0|max:1',
    'photo' => 'required|string|max:5000000', // 5MB base64
    'timestamp' => 'required|date',
    'gps' => 'nullable|array',
]);

// Sanitize
$descriptor = array_map('floatval', $request->face_descriptor);
```

**4. Audit Logging:**
```php
// Log EVERY attempt
Log::channel('face_recognition')->info('Face recognition attempt', [
    'user_id' => $user->id,
    'action' => 'attendance',
    'confidence' => $confidence,
    'result' => $result ? 'success' : 'failed',
    'ip' => $request->ip(),
    'user_agent' => $request->userAgent(),
]);
```

---

## 🚀 Deployment Strategy

### Deployment to CPanel

**Step 1: Prepare Locally**
```bash
# 1. Run migrations
php artisan migrate

# 2. Seed test data (optional)
php artisan db:seed --class=FaceRecognitionSeeder

# 3. Build assets
npm run build

# 4. Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Clear logs
> storage/logs/laravel.log
```

**Step 2: Upload to CPanel**
```
Via FTP or File Manager:

Upload:
✓ /app (all PHP code)
✓ /bootstrap
✓ /config
✓ /database/migrations (new migration files)
✓ /public (compiled assets)
✓ /resources/views (new Blade files)
✓ /routes
✓ .env (update with production values)

Do NOT upload:
✗ /node_modules
✗ /vendor (re-install with composer)
✗ /.git
✗ /storage/logs
```

**Step 3: CPanel Configuration**
```
1. Go to MySQL Databases
   - Run new migration:
     php artisan migrate --force

2. Go to File Manager
   - Set permissions: storage/ and bootstrap/cache/ to 775
   - Create: storage/faces/ directory

3. SSL Certificate
   - Ensure SSL active (Let's Encrypt)
   - Force HTTPS in .env

4. PHP Version
   - Set to PHP 8.1+

5. Test
   - Visit: https://yourdomain.com/profil/face-recognition
   - Check camera access works
```

**Step 4: face-api.js Models**
```
Option A: CDN (Recommended)
- Load from jsDelivr
- No upload needed
- Auto-updated
- URL: https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model/

Option B: Self-hosted
- Download models to local
- Upload to /public/models/
- Update path in JS: /models/
- Size: ~15MB total
```

---

## 💰 Cost Analysis

### Total Cost of Ownership (1 Year)

**Option A: Pure JavaScript**
```
Initial Setup:       Rp 0
Monthly Hosting:     Rp 0 (existing CPanel)
Maintenance:         Rp 0
Total Year 1:        Rp 0

✅ ZERO ADDITIONAL COST
```

**Option B: JavaScript + Python API (Railway.app)**
```
Initial Setup:       Rp 0
Monthly Python API:  Rp 0 (free tier)
CPanel Hosting:      Rp 0 (existing)
Total Year 1:        Rp 0

Estimated usage:
- 100 pegawai × 2 check-ins/day = 200 requests/day
- 200 × 30 days = 6,000 requests/month
- @ 500ms per request = 50 minutes/month
- Railway free tier: 500 hours/month
- Usage: 0.83 hours/month (well under limit) ✅

✅ ZERO COST with Railway free tier
```

**Option C: JavaScript + VPS**
```
Initial Setup:       Rp 0
Monthly VPS:         Rp 70,000 (Hetzner €4.5)
CPanel Hosting:      Rp 0 (existing)
Total Year 1
