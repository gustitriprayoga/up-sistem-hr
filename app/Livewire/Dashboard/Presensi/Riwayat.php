<?php

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Livewire\Attributes\Layout;

class Riwayat extends Component
{
    public $bulan;
    public $tahun;

    public function mount()
    {
        $this->bulan = Carbon::now()->month;
        $this->tahun = Carbon::now()->year;
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $user = Auth::user();
        if (!$user->user_detail_id) {
            return view('livewire.dashboard.presensi.riwayat', [
                'riwayat' => collect([]),
                'stats' => ['hadir' => 0, 'terlambat' => 0, 'izin' => 0]
            ]);
        }

        $riwayat = Presensi::where('user_detail_id', $user->user_detail_id)
            ->whereMonth('tanggal', $this->bulan)
            ->whereYear('tanggal', $this->tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        $stats = [
            'hadir' => $riwayat->where('status', 'hadir')->count(),
            'terlambat' => $riwayat->where('status', 'terlambat')->count(),
            'izin' => $riwayat->where('status', 'izin')->count(),
        ];

        return view('livewire.dashboard.presensi.riwayat', [
            'riwayat' => $riwayat,
            'stats' => $stats
        ]);
    }
}
