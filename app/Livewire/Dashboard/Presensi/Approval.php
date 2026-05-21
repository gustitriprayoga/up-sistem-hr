<?php

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use App\Models\Presensi;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Approval extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'pending';
    public $selectedPengajuan = null;
    public $showDetailModal = false;
    public $showDocumentViewer = false;

    protected $listeners = ['refresh' => '$refresh'];

    public function showDetail($id)
    {
        $this->selectedPengajuan = Presensi::with('userDetail.user')->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedPengajuan = null;
    }

    public function viewDocument()
    {
        if ($this->selectedPengajuan && $this->selectedPengajuan->foto_masuk) {
            $this->showDocumentViewer = true;
        }
    }

    public function closeDocumentViewer()
    {
        $this->showDocumentViewer = false;
    }

    public function approve($id)
    {
        try {
            $presensi = Presensi::findOrFail($id);
            $presensi->update([
                'diverifikasi' => true,
                'diverifikasi_oleh' => Auth::id()
            ]);

            Log::info('Pengajuan Izin Disetujui', ['id' => $id, 'admin' => Auth::user()->name]);

            $this->dispatch('swal', [
                'title' => 'Disetujui!',
                'text' => 'Pengajuan telah disetujui.',
                'icon' => 'success'
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal Approve Izin: ' . $e->getMessage());
        }
    }

    public function reject($id)
    {
        try {
            $presensi = Presensi::findOrFail($id);
            // Untuk reject, ubah status menjadi alpa atau status lain sesuai kebijakan
            $presensi->update([
                'status' => 'alpa',
                'keterangan' => 'Ditolak: ' . $presensi->keterangan,
                'diverifikasi' => true,
                'diverifikasi_oleh' => Auth::id()
            ]);

            Log::info('Pengajuan Izin Ditolak', ['id' => $id, 'admin' => Auth::user()->name]);

            $this->dispatch('swal', [
                'title' => 'Ditolak!',
                'text' => 'Pengajuan telah ditolak.',
                'icon' => 'warning'
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal Reject Izin: ' . $e->getMessage());
        }
    }

    public function getStatistik()
    {
        $today = now()->toDateString();
        $thisMonth = now()->format('Y-m');
        $thisWeekStart = now()->startOfWeek()->toDateString();
        $thisWeekEnd = now()->endOfWeek()->toDateString();

        return [
            'pending' => Presensi::whereIn('status', ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh'])
                ->where('diverifikasi', false)->count(),
            'today' => Presensi::whereIn('status', ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh'])
                ->whereDate('created_at', $today)->count(),
            'this_week' => Presensi::whereIn('status', ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh'])
                ->whereBetween('tanggal', [$thisWeekStart, $thisWeekEnd])->count(),
            'approved_month' => Presensi::whereIn('status', ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh'])
                ->where('diverifikasi', true)
                ->where('tanggal', 'like', $thisMonth . '%')->count(),
        ];
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $query = Presensi::with('userDetail.user')
            ->whereIn('status', ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh']);

        if ($this->statusFilter === 'pending') {
            $query->where('diverifikasi', false);
        } else {
            $query->where('diverifikasi', true);
        }

        if ($this->search) {
            $query->whereHas('userDetail.user', function($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            });
        }

        return view('livewire.dashboard.presensi.approval', [
            'pengajuan' => $query->orderBy('tanggal', 'desc')->paginate(10),
            'statistik' => $this->getStatistik()
        ]);
    }
}
