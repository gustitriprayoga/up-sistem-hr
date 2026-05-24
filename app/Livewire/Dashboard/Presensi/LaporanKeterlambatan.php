<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use App\Models\Presensi;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

class LaporanKeterlambatan extends Component
{
    use WithPagination;

    public $bulan;
    public $tahun;
    public $search = '';
    public $perPage = 20;

    public function mount()
    {
        $this->bulan = Carbon::now()->month;
        $this->tahun = Carbon::now()->year;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getLaporanData()
    {
        $keterlambatan = Presensi::with(['userDetail.user', 'userDetail.unitKerja'])
            ->whereYear('tanggal', $this->tahun)
            ->whereMonth('tanggal', $this->bulan)
            ->where(function($q) {
                $q->where('status', 'terlambat')
                  ->orWhere('terlambat', '>', 0);
            })
            ->when($this->search, function($query) {
                $query->whereHas('userDetail.user', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            })
            ->get()
            ->groupBy('user_detail_id')
            ->map(function($items) {
                $userDetail = $items->first()->userDetail;
                return [
                    'user_detail' => $userDetail,
                    'nama' => $userDetail->user->name ?? '-',
                    'nip' => $userDetail->nip ?? $userDetail->nidn ?? '-',
                    'unit_kerja' => $userDetail->unitKerja->nama ?? '-',
                    'frekuensi' => $items->count(),
                    'total_menit' => $items->sum('terlambat'),
                    'rata_rata' => round($items->avg('terlambat'), 2),
                    'denda' => $items->sum('terlambat') * 1000
                ];
            })
            ->sortByDesc('total_menit')
            ->values();

        return $keterlambatan;
    }

    public function exportCsv()
    {
        $bulan = sprintf('%04d-%02d', $this->tahun, $this->bulan);
        return redirect()->route('admin.presensi.export.laporan', ['bulan' => $bulan]);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $laporanData = $this->getLaporanData();

        // Statistik
        $totalPegawaiTerlambat = $laporanData->count();
        $totalFrekuensi = $laporanData->sum('frekuensi');
        $totalMenit = $laporanData->sum('total_menit');
        $totalDenda = $laporanData->sum('denda');

        // Pagination manual
        $currentPage = $this->getPage();
        $paginatedData = $laporanData->slice(($currentPage - 1) * $this->perPage, $this->perPage);

        return view('livewire.dashboard.presensi.laporan-keterlambatan', [
            'laporanData' => $paginatedData,
            'totalPages' => ceil($laporanData->count() / $this->perPage),
            'stats' => [
                'total_pegawai' => $totalPegawaiTerlambat,
                'total_frekuensi' => $totalFrekuensi,
                'total_menit' => $totalMenit,
                'total_denda' => $totalDenda
            ]
        ]);
    }
}
