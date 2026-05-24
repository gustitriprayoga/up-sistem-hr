<?php

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use App\Models\Presensi;
use App\Models\UserDetail;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class Monitoring extends Component
{
    public $search = '';
    public $date;
    
    // Detail modal
    public $showDetailModal = false;
    public $selectedPresensi = null;

    public function mount()
    {
        $this->date = Carbon::today()->toDateString();
    }

    public function openDetailModal($presensiId)
    {
        $this->selectedPresensi = Presensi::with(['userDetail.user', 'lokasi'])->find($presensiId);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedPresensi = null;
    }

    public function verify($id)
    {
        $presensi = Presensi::find($id);
        if ($presensi) {
            $presensi->update([
                'diverifikasi' => true,
                'diverifikasi_oleh' => Auth::id()
            ]);

            $this->dispatch('swal', [
                'title' => 'Berhasil!',
                'text' => 'Data presensi berhasil diverifikasi.',
                'icon' => 'success'
            ]);
        }
    }

    public function exportCsv()
    {
        $bulan = Carbon::parse($this->date)->format('Y-m');
        return redirect()->route('admin.presensi.export.csv', ['bulan' => $bulan]);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $presensiHariIni = Presensi::with(['userDetail.user', 'lokasi'])
            ->where('tanggal', $this->date)
            ->when($this->search, function($query) {
                $query->whereHas('userDetail.user', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('username', 'like', '%' . $this->search . '%');
                });
            })
            ->get();

        $stats = [
            'hadir' => $presensiHariIni->where('status', 'hadir')->count(),
            'terlambat' => $presensiHariIni->where('status', 'terlambat')->count(),
            'izin' => $presensiHariIni->where('status', 'izin')->count(),
            'total' => UserDetail::count(),
        ];

        return view('livewire.dashboard.presensi.monitoring', [
            'presensi' => $presensiHariIni,
            'stats' => $stats
        ]);
    }
}
