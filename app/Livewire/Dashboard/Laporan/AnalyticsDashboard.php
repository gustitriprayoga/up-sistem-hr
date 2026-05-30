<?php

namespace App\Livewire\Dashboard\Laporan;

use Livewire\Component;
use App\Models\UserDetail;
use App\Models\UnitKerja;
use App\Models\Presensi;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;

class AnalyticsDashboard extends Component
{
    public function getPegawaiPerUnit()
    {
        return UnitKerja::withCount('userDetails')
            ->orderBy('user_details_count', 'desc')
            ->take(5)
            ->get();
    }

    public function getTrenAbsensi()
    {
        // Ambil data absensi 7 hari terakhir
        return Presensi::select(DB::raw('DATE(tanggal) as date'), DB::raw('count(*) as total'))
            ->where('tanggal', '>=', now()->subDays(7))
            ->groupBy('date')
            ->get();
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard.laporan.analytics-dashboard', [
            'totalPegawai' => UserDetail::where('aktif', true)->count(),
            'pegawaiPerUnit' => $this->getPegawaiPerUnit(),
            'trenAbsensi' => $this->getTrenAbsensi(),
        ]);
    }
}
