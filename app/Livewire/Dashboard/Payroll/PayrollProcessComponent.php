<?php

namespace App\Livewire\Dashboard\Payroll;

use App\Models\Penggajian;
use App\Models\DetailPenggajian;
use App\Services\PayrollService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class PayrollProcessComponent extends Component
{
    use WithPagination;

    public $bulan;
    public $tahun;
    public $showModalGenerate = false;
    
    // Stats
    public $totalDraft = 0;
    public $totalSelesai = 0;

    protected $payrollService;

    public function boot(PayrollService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

    public function mount()
    {
        $this->bulan = date('m');
        $this->tahun = date('Y');
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $history = Penggajian::with(['pembuat', 'penyetuju'])
            ->withCount('details')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->paginate(10);

        return view('livewire.dashboard.payroll.payroll-process', [
            'history' => $history,
            'listBulan' => [
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
            ]
        ]);
    }

    public function generate()
    {
        try {
            $this->payrollService->generatePayroll($this->bulan, $this->tahun, Auth::id());
            $this->dispatch('swal', [
                'title' => 'Berhasil!',
                'text' => "Data gaji periode {$this->bulan}/{$this->tahun} berhasil dibuat.",
                'icon' => 'success'
            ]);
            $this->showModalGenerate = false;
        } catch (\Exception $e) {
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text' => $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }

    public function delete($id)
    {
        $penggajian = Penggajian::findOrFail($id);
        if ($penggajian->status !== 'draft') {
            $this->dispatch('swal', ['title' => 'Gagal!', 'text' => 'Hanya data draf yang bisa dihapus.', 'icon' => 'error']);
            return;
        }

        $penggajian->delete();
        $this->dispatch('swal', ['title' => 'Dihapus!', 'text' => 'Periode gaji berhasil dihapus.', 'icon' => 'success']);
    }
}
