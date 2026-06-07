<?php

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\FaceEnrollmentRequest;

class FaceEnrollmentApproval extends Component
{
    use WithPagination;

    public string $statusFilter = 'pending';
    public ?string $selectedId = null;
    public bool $showModal = false;
    public string $reviewNotes = '';

    public function filterBy(string $status): void
    {
        $this->statusFilter = $status;
        $this->resetPage();
    }

    public function viewRequest(string $id): void
    {
        $this->selectedId = $id;
        $this->reviewNotes = '';
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->selectedId = null;
        $this->reviewNotes = '';
    }

    public function getSelectedRequestProperty(): ?FaceEnrollmentRequest
    {
        if (!$this->selectedId) {
            return null;
        }

        return FaceEnrollmentRequest::with(['userDetail', 'reviewer'])
            ->find($this->selectedId);
    }

    public function approve(): void
    {
        $request = $this->selectedRequest;

        if (!$request || !$request->isPending()) {
            return;
        }

        $request->approve(auth()->id(), $this->reviewNotes ?: null);

        $this->closeModal();

        $this->dispatch('swal', [
            'title' => 'Disetujui',
            'text' => 'Permintaan pendaftaran ulang telah disetujui.',
            'icon' => 'success'
        ]);
    }

    public function reject(): void
    {
        $request = $this->selectedRequest;

        if (!$request || !$request->isPending()) {
            return;
        }

        $request->reject(auth()->id(), $this->reviewNotes ?: null);

        $this->closeModal();

        $this->dispatch('swal', [
            'title' => 'Ditolak',
            'text' => 'Permintaan pendaftaran ulang telah ditolak.',
            'icon' => 'info'
        ]);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $query = FaceEnrollmentRequest::with(['userDetail', 'reviewer']);

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $requests = $query->latest('requested_at')->paginate(10);

        $pendingCount = FaceEnrollmentRequest::pending()->count();

        return view('livewire.dashboard.presensi.face-enrollment-approval', [
            'requests' => $requests,
            'pendingCount' => $pendingCount,
        ]);
    }
}
