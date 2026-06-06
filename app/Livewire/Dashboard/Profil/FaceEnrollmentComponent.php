<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard\Profil;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Services\FaceRecognition\FaceRecognitionService;

class FaceEnrollmentComponent extends Component
{
    public string $step = 'enroll'; // CHANGED: Skip consent for testing
    public string $enrollmentStatus = 'not_consented';
    public int $enrollmentPhotos = 0;
    public bool $hasConsent = false;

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

        if ($this->enrollmentStatus === 'active') {
            $this->step = 'success';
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
        
        return $userDetail;
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard.profil.face-enrollment');
    }
}
