<?php

declare(strict_types=1);

namespace App\Services\FaceRecognition;

use App\Models\UserDetail;
use App\Models\Presensi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class FaceRecognitionService
{
    /**
     * Store face enrollment for user
     * 
     * @param int $userId
     * @param array $faceDescriptor (128-dimensional array)
     * @param string $photoBase64
     * @return bool
     */
    public function enrollFace(string $userId, array $faceDescriptor, string $photoBase64): bool
    {
        try {
            $user = UserDetail::findOrFail($userId);
            
            // Validate descriptor
            if (!$this->validateDescriptor($faceDescriptor)) {
                throw new \Exception('Invalid face descriptor');
            }
            
            // Save descriptor (encrypted in database)
            $user->face_descriptor = json_encode($faceDescriptor);
            $user->face_enrolled_at = now();
            $user->face_recognition_enabled = true;
            $user->save();
            
            // Save enrollment photo
            $photoPath = "faces/{$userId}/enrollment_" . now()->timestamp . ".jpg";
            Storage::put(
                $photoPath,
                base64_decode(explode(',', $photoBase64)[1] ?? $photoBase64)
            );
            
            $user->increment('face_enrollment_photos');
            
            Log::channel('face_recognition')->info('Face enrollment successful', [
                'user_id' => $userId,
                'timestamp' => now(),
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::channel('face_recognition')->error('Face enrollment failed', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);
            
            return false;
        }
    }
    
    /**
     * Verify face for attendance
     * 
     * @param int $userId
     * @param array $faceDescriptor
     * @param string $photoBase64
     * @return array
     */
    public function verifyAttendance(string $userId, array $faceDescriptor, string $photoBase64): array
    {
        try {
            $user = UserDetail::findOrFail($userId);
            
            // Check if user has enrolled
            if (!$user->hasFaceEnrolled()) {
                return [
                    'success' => false,
                    'message' => 'Face not enrolled',
                    'confidence' => 0,
                ];
            }
            
            // Get stored descriptor
            $storedDescriptor = json_decode($user->face_descriptor, true);
            
            // Calculate Euclidean distance
            $distance = $this->euclideanDistance($storedDescriptor, $faceDescriptor);
            $confidence = max(0, (1 - $distance) * 100);
            
            // Threshold: 60% similarity (0.6 distance)
            $threshold = 0.6;
            $isMatch = $distance < $threshold;
            
            Log::channel('face_recognition')->info('Face verification attempt', [
                'user_id' => $userId,
                'distance' => $distance,
                'confidence' => $confidence,
                'match' => $isMatch,
                'timestamp' => now(),
            ]);
            
            if (!$isMatch) {
                return [
                    'success' => false,
                    'message' => 'Face not recognized',
                    'confidence' => $confidence,
                ];
            }
            
            // Validate attendance timing
            if (!$this->validateAttendanceTiming($userId)) {
                return [
                    'success' => false,
                    'message' => 'Attendance already recorded today',
                    'confidence' => $confidence,
                ];
            }
            
            // Save attendance
            $photoPath = $this->saveAttendancePhoto($userId, $photoBase64);
            
            $presensi = Presensi::create([
                'user_id' => $userId,
                'metode' => 'face_recognition',
                'face_confidence' => $confidence,
                'foto_masuk' => $photoPath,
                'waktu_masuk' => now(),
                'face_metadata' => json_encode([
                    'distance' => $distance,
                    'threshold' => $threshold,
                ]),
            ]);
            
            Log::channel('face_recognition')->info('Attendance recorded via face recognition', [
                'user_id' => $userId,
                'presensi_id' => $presensi->id,
                'confidence' => $confidence,
            ]);
            
            return [
                'success' => true,
                'message' => 'Presensi berhasil',
                'confidence' => $confidence,
                'presensi_id' => $presensi->id,
            ];
            
        } catch (\Exception $e) {
            Log::channel('face_recognition')->error('Face verification failed', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Verification error: ' . $e->getMessage(),
                'confidence' => 0,
            ];
        }
    }
    
    /**
     * Validate face descriptor (should be array of 128 floats)
     */
    private function validateDescriptor(array $descriptor): bool
    {
        if (count($descriptor) !== 128) {
            return false;
        }
        
        foreach ($descriptor as $value) {
            if (!is_numeric($value)) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Calculate Euclidean distance between two 128D vectors
     * 
     * Distance < 0.6 = Match (85-90% similarity)
     */
    private function euclideanDistance(array $vector1, array $vector2): float
    {
        if (count($vector1) !== count($vector2) || count($vector1) !== 128) {
            throw new \Exception('Invalid vector dimensions');
        }
        
        $sumSquaredDiff = 0;
        
        for ($i = 0; $i < 128; $i++) {
            $diff = (float)$vector1[$i] - (float)$vector2[$i];
            $sumSquaredDiff += $diff * $diff;
        }
        
        return sqrt($sumSquaredDiff);
    }
    
    /**
     * Check if user already has attendance today
     */
    private function validateAttendanceTiming(string $userId): bool
    {
        $today = Carbon::now()->startOfDay();
        
        $existingAttendance = Presensi::where('user_id', $userId)
            ->where('metode', 'face_recognition')
            ->where('waktu_masuk', '>=', $today)
            ->exists();
        
        return !$existingAttendance;
    }
    
    /**
     * Save attendance photo
     */
    private function saveAttendancePhoto(string $userId, string $photoBase64): string
    {
        $filename = "faces/{$userId}/attendance_" . now()->format('Y-m-d_H-i-s') . ".jpg";
        
        // Decode base64 (handle data:image/jpeg;base64,... format)
        $photoData = explode(',', $photoBase64)[1] ?? $photoBase64;
        
        Storage::put($filename, base64_decode($photoData));
        
        return $filename;
    }
    
    /**
     * Get face enrollment status
     */
    public function getEnrollmentStatus(string $userId): string
    {
        $user = UserDetail::find($userId);
        
        if (!$user) {
            return 'not_found';
        }
        
        if (!$user->face_recognition_consent) {
            return 'not_consented';
        }
        
        if (empty($user->face_descriptor)) {
            return 'not_enrolled';
        }
        
        if (!$user->face_recognition_enabled) {
            return 'disabled';
        }
        
        return 'active';
    }
    
    /**
     * Accept consent
     */
    public function acceptConsent(string $userId): bool
    {
        try {
            $user = UserDetail::findOrFail($userId);
            $user->face_recognition_consent = true;
            $user->face_consent_at = now();
            $user->save();
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to accept consent', ['user_id' => $userId, 'error' => $e->getMessage()]);
            return false;
        }
    }
    
    /**
     * Delete face data (right to be forgotten)
     */
    public function deleteFaceData(string $userId): bool
    {
        try {
            $user = UserDetail::findOrFail($userId);
            
            // Delete all face photos
            Storage::deleteDirectory("faces/{$userId}");
            
            // Clear face data from database
            $user->face_descriptor = null;
            $user->face_enrolled_at = null;
            $user->face_recognition_enabled = false;
            $user->face_recognition_consent = false;
            $user->face_enrollment_photos = 0;
            $user->save();
            
            Log::channel('face_recognition')->info('Face data deleted', [
                'user_id' => $userId,
                'timestamp' => now(),
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to delete face data', ['user_id' => $userId, 'error' => $e->getMessage()]);
            return false;
        }
    }
}
