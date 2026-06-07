<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard\Profil;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Services\FaceRecognition\FaceRecognitionService;
use App\Models\FaceEnrollmentRequest;

#[Layout('layouts.dashboard')]
class FaceEnrollmentComponent extends Component
{
    public string $step = 'enroll'; // Overridden by checkStatus() based on real data
    public string $enrollmentStatus = 'not_consented';
    public int $enrollmentPhotos = 0;
    public bool $hasConsent = false;

    // Re-enrollment approval workflow
    public bool $isAdmin = false;
    public array $enrolledPhotos = [];
    public bool $hasPendingRequest = false;
    public ?string $lastRequestStatus = null;

    protected FaceRecognitionService $faceService;

    public function boot(FaceRecognitionService $faceService)
    {
        $this->faceService = $faceService;
    }

    public function mount()
    {
        $this->checkStatus();
    }

    public function checkStatus()
    {
        $this->isAdmin = auth()->user()?->hasRole('admin') ?? false;
        $user = auth()->user()?->userDetail;
        
        // Auto-create minimal userDetail for admins if missing
        if (!$user && auth()->user()->hasRole('admin')) {
            $user = $this->createMinimalUserDetailForAdmin();
        }
        
        if (!$user) {
            $this->enrollmentStatus = 'not_consented';
            $this->hasConsent = false;
            $this->enrollmentPhotos = 0;
            $this->step = 'consent';
            return;
        }
        
        $this->enrollmentStatus = $user->getFaceEnrollmentStatus();
        $this->hasConsent = $user->face_recognition_consent ?? false;
        $this->enrollmentPhotos = $user->face_enrollment_photos ?? 0;

        // The multi-angle enrollment flow saves photos but does not (yet) produce
        // a face_descriptor, so getFaceEnrollmentStatus() alone can't detect it.
        // Treat saved photos + an enrolled_at timestamp as a completed enrollment.
        $isEnrolled = $this->enrollmentStatus === 'active'
            || (($user->face_enrollment_photos ?? 0) > 0 && $user->face_enrolled_at !== null);

        if ($isEnrolled) {
            $this->step = 'success';
            $this->loadEnrolledPhotos($user);
            $this->checkPendingRequest($user);
        } elseif ($this->hasConsent) {
            $this->step = 'enroll';
        } else {
            $this->step = 'consent';
        }
    }

    public function acceptConsent()
    {
        $user = auth()->user()?->userDetail;
        
        // Auto-create minimal userDetail for admins if missing
        if (!$user && auth()->user()->hasRole('admin')) {
            $user = $this->createMinimalUserDetailForAdmin();
        }
        
        if (!$user) {
            $this->dispatch('swal', [
                'title' => 'Error',
                'text' => 'Profil detail tidak ditemukan. Silakan lengkapi profil terlebih dahulu.',
                'icon' => 'error'
            ]);
            return;
        }

        $success = $this->faceService->acceptConsent($user->id);

        if ($success) {
            $this->hasConsent = true;
            $this->step = 'enroll';

            $this->dispatch('swal', [
                'title' => 'Persetujuan Diterima',
                'text' => 'Anda sekarang dapat mendaftarkan wajah Anda.',
                'icon' => 'success'
            ]);
        } else {
            $this->dispatch('swal', [
                'title' => 'Error',
                'text' => 'Gagal menerima persetujuan.',
                'icon' => 'error'
            ]);
        }
    }

    public function processEnrollment($photoData)
    {
        $user = auth()->user()?->userDetail;
        
        // Auto-create minimal userDetail for admins if missing
        if (!$user && auth()->user()->hasRole('admin')) {
            $user = $this->createMinimalUserDetailForAdmin();
        }
        
        if (!$user) {
            $this->dispatch('swal', [
                'title' => 'Error',
                'text' => 'Profil detail tidak ditemukan.',
                'icon' => 'error'
            ]);
            return;
        }

        try {
            // Check if $photoData is array (multi-angle) or single photo
            $photos = is_array($photoData) ? $photoData : [$photoData];
            $savedPaths = [];
            
            // Photo angle descriptions for multi-angle enrollment
            $angleDescriptions = [
                'front',      // Wajah lurus
                'left',       // Kepala kiri
                'right',      // Kepala kanan
                'up',         // Lihat atas
                'down'        // Lihat bawah
            ];

            // Process each photo
            foreach ($photos as $index => $photo) {
                // Decode base64 photo
                $photoDecoded = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $photo));
                
                if (!$photoDecoded) {
                    throw new \Exception('Invalid photo data at index ' . ($index + 1));
                }

                // Generate descriptive filename
                $angle = $angleDescriptions[$index] ?? 'photo_' . ($index + 1);
                $photoPath = 'faces/' . $user->id . '/enrollment_' . $angle . '_' . time() . '.jpg';
                
                // Save photo to storage
                \Storage::disk('public')->put($photoPath, $photoDecoded);
                $savedPaths[] = $photoPath;
                
                \Log::info("Face enrollment photo saved: {$photoPath}");
            }

            // Update user enrollment data
            $user->face_enrollment_photos = count($savedPaths);
            $user->face_enrolled_at = now();
            $user->face_recognition_enabled = true;
            // User actively submitted biometric data, so record consent for consistency
            $user->face_recognition_consent = true;
            if (empty($user->face_consent_at) && \Schema::hasColumn('user_details', 'face_consent_at')) {
                $user->face_consent_at = now();
            }
            
            // Note: Photo paths are stored in file system with descriptive naming:
            // enrollment_front_*.jpg, enrollment_left_*.jpg, etc.
            // No need to store paths in database - can reconstruct from file system
            // Clear any pending/approved re-enrollment requests now that enrollment is done
            FaceEnrollmentRequest::where('user_detail_id', $user->id)
                ->whereIn('status', ['pending', 'approved'])
                ->delete();

            $user->save();

            $this->checkStatus();
            
            $this->dispatch('swal', [
                'title' => 'Berhasil!',
                'text' => count($savedPaths) . ' foto berhasil disimpan. Enrollment lengkap!',
                'icon' => 'success'
            ]);

        } catch (\Exception $e) {
            \Log::error('Face enrollment error: ' . $e->getMessage());
            
            $this->dispatch('swal', [
                'title' => 'Error',
                'text' => 'Gagal memproses foto: ' . $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }

    /**
     * Load enrolled photos from storage for gallery display
     */
    private function loadEnrolledPhotos($user): void
    {
        $directory = 'faces/' . $user->id;

        if (!\Storage::disk('public')->exists($directory)) {
            $this->enrolledPhotos = [];
            return;
        }

        $this->enrolledPhotos = collect(\Storage::disk('public')->files($directory))
            ->filter(fn($file) => str_contains($file, 'enrollment_'))
            ->sortByDesc(fn($file) => \Storage::disk('public')->lastModified($file))
            ->take(5)
            ->map(fn($file) => \Storage::url($file))
            ->values()
            ->toArray();
    }

    /**
     * Check the latest re-enrollment request status for this user
     */
    private function checkPendingRequest($user): void
    {
        $request = FaceEnrollmentRequest::where('user_detail_id', $user->id)
            ->latest('requested_at')
            ->first();

        $this->hasPendingRequest = $request?->isPending() ?? false;
        $this->lastRequestStatus = $request?->status;
    }

    /**
     * Request re-enrollment. Admins bypass approval; users create a pending request.
     */
    public function requestReenrollment()
    {
        $user = auth()->user()?->userDetail;

        if (!$user) {
            $this->dispatch('swal', [
                'title' => 'Error',
                'text' => 'Profil detail tidak ditemukan.',
                'icon' => 'error'
            ]);
            return;
        }

        // Admin bypass: langsung diizinkan mendaftar ulang
        if ($this->isAdmin) {
            $this->step = 'enroll';
            $this->dispatch('swal', [
                'title' => 'Mode Admin',
                'text' => 'Anda dapat langsung melakukan pendaftaran ulang.',
                'icon' => 'info'
            ]);
            return;
        }

        // Cegah duplikat request
        $existing = FaceEnrollmentRequest::where('user_detail_id', $user->id)
            ->pending()
            ->exists();

        if ($existing) {
            $this->dispatch('swal', [
                'title' => 'Sudah Diajukan',
                'text' => 'Anda sudah memiliki permintaan yang menunggu persetujuan admin.',
                'icon' => 'info'
            ]);
            return;
        }

        // Minta alasan via SweetAlert prompt (ditangani di frontend)
        $this->dispatch('prompt-reenrollment-reason');
    }

    /**
     * Persist the re-enrollment request after the user provides a reason
     */
    public function submitReenrollmentRequest($reason = null)
    {
        $user = auth()->user()?->userDetail;

        if (!$user) {
            return;
        }

        FaceEnrollmentRequest::create([
            'user_detail_id' => $user->id,
            'status' => FaceEnrollmentRequest::STATUS_PENDING,
            'reason' => $reason,
            'requested_at' => now(),
        ]);

        $this->checkStatus();

        $this->dispatch('swal', [
            'title' => 'Permintaan Terkirim',
            'text' => 'Permintaan pendaftaran ulang Anda telah dikirim dan menunggu persetujuan admin.',
            'icon' => 'success'
        ]);
    }

    /**
     * Start re-enrollment after an admin has approved the request
     */
    public function startReenrollment()
    {
        $user = auth()->user()?->userDetail;

        if (!$user) {
            return;
        }

        if (!$this->isAdmin) {
            $approved = FaceEnrollmentRequest::where('user_detail_id', $user->id)
                ->approved()
                ->exists();

            if (!$approved) {
                $this->dispatch('swal', [
                    'title' => 'Belum Disetujui',
                    'text' => 'Permintaan pendaftaran ulang Anda belum disetujui admin.',
                    'icon' => 'warning'
                ]);
                return;
            }
        }

        $this->step = 'enroll';
    }

    public function resetEnrollment()
    {
        $user = auth()->user()?->userDetail;

        if (!$user) {
            $this->dispatch('swal', [
                'title' => 'Error',
                'text' => 'Profil detail tidak ditemukan.',
                'icon' => 'error'
            ]);
            return;
        }

        $success = $this->faceService->deleteFaceData($user->id);

        if ($success) {
            $this->checkStatus();
            $this->step = 'consent';

            $this->dispatch('swal', [
                'title' => 'Reset Successful',
                'text' => 'Your face data has been deleted.',
                'icon' => 'success'
            ]);
        } else {
            $this->dispatch('swal', [
                'title' => 'Error',
                'text' => 'Failed to reset enrollment.',
                'icon' => 'error'
            ]);
        }
    }

    /**
     * Create minimal userDetail for admin testing purposes
     */
    private function createMinimalUserDetailForAdmin()
    {
        $currentUser = auth()->user();
        
        // Create minimal userDetail with just the essentials
        $userDetail = $currentUser->userDetail()->create([
            'nama_lengkap' => $currentUser->name ?? 'Admin User',
            'email' => $currentUser->email,
        ]);
        
        // CRITICAL: Update the User's user_detail_id to establish the backlink
        // (User belongsTo UserDetail via users.user_detail_id FK)
        $currentUser->user_detail_id = $userDetail->id;
        $currentUser->save();
        
        return $userDetail;
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard.profil.face-enrollment');
    }
}
