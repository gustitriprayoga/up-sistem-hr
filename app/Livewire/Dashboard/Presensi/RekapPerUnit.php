<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use App\Models\UnitKerja;
use App\Models\Presensi;
use Carbon\Carbon;
use Livewire\Attributes\Layout;

class RekapPerUnit extends Component
{
    public $bulan;
    public $tahun;
    public $search = '';

    public function mount()
    {
        $this->bulan = Carbon::now()->month;
        $this->tahun = Carbon::now()->year;
    }

    public function getRekapData()
    {
        $unitKerja = UnitKerja::with(['userDetails.user'])
            ->when($this->search, function($query) {
                $query->where('nama', 'like', '%' . $this->search . '%');
            })
            ->get();

        $data = [];

        foreach ($unitKerja as $unit) {
            $totalPegawai = $unit->userDetails->count();
            
            if ($totalPegawai == 0) continue;

            $userDetailIds = $unit->userDetails->pluck('id');

            $totalHadir = Presensi::whereIn('user_detail_id', $userDetailIds)
                ->whereYear('tanggal', $this->tahun)
                ->whereMonth('tanggal', $this->bulan)
                ->where('status', 'hadir')
                ->count();

            $totalTerlambat = Presensi::whereIn('user_detail_id', $userDetailIds)
                ->whereYear('tanggal', $this->tahun)
                ->whereMonth('tanggal', $this->bulan)
                ->where('status', 'terlambat')
                ->count();

            $totalIzin = Presensi::whereIn('user_detail_id', $userDetailIds)
                ->whereYear('tanggal', $this->tahun)
                ->whereMonth('tanggal', $this->bulan)
                ->where('status', 'izin')
                ->count();

            $totalSakit = Presensi::whereIn('user_detail_id', $userDetailIds)
                ->whereYear('tanggal', $this->tahun)
                ->whereMonth('tanggal', $this->bulan)
                ->where('status', 'sakit')
                ->count();

            $totalCuti = Presensi::whereIn('user_detail_id', $userDetailIds)
                ->whereYear('tanggal', $this->tahun)
                ->whereMonth('tanggal', $this->bulan)
                ->where('status', 'cuti')
                ->count();

            $totalAlpha = Presensi::whereIn('user_detail_id', $userDetailIds)
                ->whereYear('tanggal', $this->tahun)
                ->whereMonth('tanggal', $this->bulan)
                ->where('status', 'alpa')
                ->count();

            $totalKehadiran = $totalHadir + $totalTerlambat;
            $totalHariKerja = Carbon::create($this->tahun, $this->bulan, 1)->daysInMonth * $totalPegawai;
            $persentase = $totalHariKerja > 0 ? round(($totalKehadiran / $totalHariKerja) * 100, 2) : 0;

            $data[] = [
                'unit' => $unit,
                'total_pegawai' => $totalPegawai,
                'total_hadir' => $totalHadir,
                'total_terlambat' => $totalTerlambat,
                'total_izin' => $totalIzin,
                'total_sakit' => $totalSakit,
                'total_cuti' => $totalCuti,
                'total_alpha' => $totalAlpha,
                'persentase' => $persentase
            ];
        }

        return collect($data)->sortByDesc('persentase')->values();
    }

    public function exportCsv()
    {
        $bulan = sprintf('%04d-%02d', $this->tahun, $this->bulan);
        return redirect()->route('admin.presensi.export.per-unit', ['bulan' => $bulan]);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $rekapData = $this->getRekapData();

        // Statistik Global
        $totalPegawai = $rekapData->sum('total_pegawai');
        $totalHadir = $rekapData->sum('total_hadir');
        $totalTerlambat = $rekapData->sum('total_terlambat');
        $totalIzin = $rekapData->sum('total_izin');

        return view('livewire.dashboard.presensi.rekap-per-unit', [
            'rekapData' => $rekapData,
            'stats' => [
                'total_pegawai' => $totalPegawai,
                'total_hadir' => $totalHadir,
                'total_terlambat' => $totalTerlambat,
                'total_izin' => $totalIzin
            ]
        ]);
    }
}
