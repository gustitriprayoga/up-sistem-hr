<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard\Payroll;

use App\Models\DetailPenggajian;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class SlipMandiriComponent extends Component
{
    use WithPagination;

    public $searchYear = '';
    
    // Preview Modal
    public $showPreviewModal = false;
    public $selectedDetailId = null;

    public function mount()
    {
        $this->searchYear = (string) now()->year;
    }

    public function openPreview($id)
    {
        // Validasi keamanan: Pastikan detail penggajian ini milik user yang sedang login!
        $userDetailId = Auth::user()->userDetail->id ?? null;
        
        if (!$userDetailId) {
            $this->dispatch('swal', [
                'title' => 'Galat!',
                'text' => 'Profil pegawai Anda tidak ditemukan.',
                'icon' => 'error'
            ]);
            return;
        }

        $detail = DetailPenggajian::where('id', $id)
            ->where('user_detail_id', $userDetailId)
            ->first();

        if (!$detail) {
            $this->dispatch('swal', [
                'title' => 'Akses Ditolak!',
                'text' => 'Anda tidak memiliki hak untuk melihat slip gaji ini.',
                'icon' => 'error'
            ]);
            return;
        }

        $this->selectedDetailId = $id;
        $this->showPreviewModal = true;
    }

    public function closePreview()
    {
        $this->showPreviewModal = false;
        $this->selectedDetailId = null;
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $userDetailId = Auth::user()->userDetail->id ?? null;

        if (!$userDetailId) {
            return view('livewire.dashboard.payroll.slip-mandiri', [
                'slips' => collect(),
                'error' => 'Profil pegawai Anda belum diset oleh Administrator. Silakan hubungi bagian HRD.'
            ]);
        }

        $slips = DetailPenggajian::with(['penggajian'])
            ->where('user_detail_id', $userDetailId)
            ->whereHas('penggajian', function ($query) {
                $query->where('status', 'disetujui'); // Hanya tampilkan yang sudah disetujui/finalisasi
                if ($this->searchYear) {
                    $query->where('tahun', $this->searchYear);
                }
            })
            ->orderBy(
                \App\Models\Penggajian::select('tahun')
                    ->whereColumn('penggajian.id', 'detail_penggajian.penggajian_id')
                    ->limit(1),
                'desc'
            )
            ->orderBy(
                \App\Models\Penggajian::select('bulan')
                    ->whereColumn('penggajian.id', 'detail_penggajian.penggajian_id')
                    ->limit(1),
                'desc'
            )
            ->paginate(12);

        return view('livewire.dashboard.payroll.slip-mandiri', [
            'slips' => $slips,
            'listBulan' => [
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
            ]
        ]);
    }
}
