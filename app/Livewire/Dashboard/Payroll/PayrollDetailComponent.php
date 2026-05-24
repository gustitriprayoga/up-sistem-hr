<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard\Payroll;

use App\Models\Penggajian;
use App\Models\DetailPenggajian;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class PayrollDetailComponent extends Component
{
    use WithPagination;

    public $payrollId;
    public $search = '';
    
    public function mount($id)
    {
        $this->payrollId = $id;
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $payroll = Penggajian::with(['pembuat', 'penyetuju'])
            ->withCount('details')
            ->findOrFail($this->payrollId);

        $details = DetailPenggajian::with(['userDetail', 'items'])
            ->where('penggajian_id', $this->payrollId)
            ->when($this->search, function($query) {
                $query->whereHas('userDetail', function($q) {
                    $q->where('nama_lengkap', 'like', '%' . $this->search . '%');
                });
            })
            ->paginate(20);

        return view('livewire.dashboard.payroll.payroll-detail', [
            'payroll' => $payroll,
            'details' => $details,
            'listBulan' => [
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
            ]
        ]);
    }

    public function finalize()
    {
        $payroll = Penggajian::findOrFail($this->payrollId);
        
        if ($payroll->status !== 'draft') {
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text' => 'Hanya payroll berstatus draf yang bisa difinalisasi.',
                'icon' => 'error'
            ]);
            return;
        }

        $payroll->update([
            'status' => 'disetujui',
            'disetujui_oleh' => Auth::id()
        ]);

        $this->dispatch('swal', [
            'title' => 'Berhasil!',
            'text' => 'Payroll telah difinalisasi.',
            'icon' => 'success'
        ]);
    }
}
