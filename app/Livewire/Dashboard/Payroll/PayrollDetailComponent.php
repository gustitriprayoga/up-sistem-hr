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
    
    // Preview Modal
    public $showPreviewModal = false;
    public $selectedDetailId = null;
    
    public function mount($id)
    {
        $this->payrollId = $id;
    }

    public function openPreview($id)
    {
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

    public function exportBpjsKesehatan()
    {
        return redirect()->route('admin.payroll.export-bpjs-kesehatan', ['penggajian_id' => $this->payrollId]);
    }

    public function exportBpjsKetenagakerjaan()
    {
        return redirect()->route('admin.payroll.export-bpjs-ketenagakerjaan', ['penggajian_id' => $this->payrollId]);
    }

    public function exportPph21()
    {
        return redirect()->route('admin.payroll.export-pph21', ['penggajian_id' => $this->payrollId]);
    }

    public function exportBankTransfer()
    {
        return redirect()->route('admin.payroll.export-bank-transfer', ['penggajian_id' => $this->payrollId]);
    }

    /**
     * Kirim slip gaji via email ke SATU pegawai.
     */
    public function sendSlipEmail($detailId)
    {
        $detail = DetailPenggajian::with('userDetail.user')->find($detailId);
        $email = $detail?->userDetail?->user?->email;

        if (!$email) {
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text' => 'Pegawai ini tidak memiliki alamat email.',
                'icon' => 'error'
            ]);
            return;
        }

        \App\Jobs\SendSlipGajiEmailJob::dispatch($this->payrollId, $detailId);

        $this->dispatch('swal', [
            'title' => 'Dikirim!',
            'text' => "Slip gaji sedang dikirim ke {$email}",
            'icon' => 'success'
        ]);
    }

    /**
     * Kirim slip gaji via email ke SEMUA pegawai di periode ini.
     */
    public function sendAllSlipEmail()
    {
        $payroll = \App\Models\Penggajian::findOrFail($this->payrollId);

        if (!in_array($payroll->status, ['disetujui', 'dibayar'])) {
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text' => 'Slip hanya bisa dikirim untuk payroll yang sudah difinalisasi.',
                'icon' => 'error'
            ]);
            return;
        }

        \App\Jobs\SendSlipGajiEmailJob::dispatch($this->payrollId);

        $this->dispatch('swal', [
            'title' => 'Proses Dimulai!',
            'text' => 'Slip gaji sedang dikirim ke semua pegawai via email. Proses berjalan di background.',
            'icon' => 'success'
        ]);
    }
}
