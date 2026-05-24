<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\UserDetail;
use App\Models\User;
use App\Models\Fakultas;
use App\Models\Prodi;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    public $personalStats = [];
    // Stats for Admin & HR
    public $adminStats = [];
    // Stats for Finance
    public $financeStats = [];
    // Stats for Mahasiswa
    public $mahasiswaStats = [];
    
    public $isProfileIncomplete = false;
    public $totalPegawai = 0;
    public $totalUser = 0;

    public function mount()
    {
        $user = Auth::user();
        $this->isProfileIncomplete = $user->needsProfileCompletionCheck();
        $this->totalPegawai = UserDetail::count();
        $this->totalUser = User::count();

        // 1. Admin & Pimpinan HR Stats
        if ($user->hasAnyRole(['admin', 'pimpinan_hr'])) {
            $this->adminStats = [
                'hadir_hari_ini' => \App\Models\Presensi::where('tanggal', now()->toDateString())->where('status', 'hadir')->count(),
                'terlambat_hari_ini' => \App\Models\Presensi::where('tanggal', now()->toDateString())->where('terlambat', '>', 0)->count(),
                'izin_hari_ini' => \App\Models\Presensi::where('tanggal', now()->toDateString())->whereIn('status', ['izin', 'sakit', 'cuti'])->count(),
                'total_unit' => \App\Models\UnitKerja::count(),
                'total_jabatan' => \App\Models\Jabatan::count(),
            ];
        }

        // 2. Keuangan Stats
        if ($user->hasRole('keuangan') || $user->hasAnyRole(['admin', 'pimpinan_hr'])) {
            $lastPayroll = \App\Models\Penggajian::where('status', 'locked')->latest()->first();
            $this->financeStats = [
                'total_anggaran_last' => $lastPayroll ? \App\Models\DetailPenggajian::where('penggajian_id', $lastPayroll->id)->sum('gaji_bersih') : 0,
                'pending_transfers' => \App\Models\DetailPenggajian::where('sudah_ditransfer', false)->count(),
                'total_transferred' => \App\Models\DetailPenggajian::where('sudah_ditransfer', true)->count(),
                'periode_aktif' => \App\Models\Penggajian::where('status', 'open')->first()?->bulan ?? '-',
            ];
        }

        // 3. Dosen & Pegawai Stats (Personal)
        if ($user->hasAnyRole(['dosen', 'pegawai'])) {
            $userDetail = $user->userDetail;
            $this->personalStats = [
                'hadir' => 0,
                'terlambat' => 0,
                'izin' => 0,
                'gaji_terakhir' => 0,
                'sisa_cuti' => 12, // Default jatah
            ];

            if ($userDetail) {
                $bulanIni = now()->month;
                $tahunIni = now()->year;
                
                $this->personalStats['hadir'] = \App\Models\Presensi::where('user_detail_id', $userDetail->id)
                    ->whereMonth('tanggal', $bulanIni)->whereYear('tanggal', $tahunIni)
                    ->where('status', 'hadir')->count();

                $this->personalStats['terlambat'] = \App\Models\Presensi::where('user_detail_id', $userDetail->id)
                    ->whereMonth('tanggal', $bulanIni)->whereYear('tanggal', $tahunIni)
                    ->where('terlambat', '>', 0)->count();

                $this->personalStats['izin'] = \App\Models\Presensi::where('user_detail_id', $userDetail->id)
                    ->whereMonth('tanggal', $bulanIni)->whereYear('tanggal', $tahunIni)
                    ->whereIn('status', ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh'])->count();

                $this->personalStats['gaji_terakhir'] = \App\Models\DetailPenggajian::where('user_detail_id', $userDetail->id)
                    ->latest()->first()?->gaji_bersih ?? 0;
                
                // Cek kuota cuti
                $kuotaCuti = \App\Models\Presensi::where('user_detail_id', $userDetail->id)
                    ->where('status', 'cuti')
                    ->whereYear('tanggal', $tahunIni)
                    ->count();
                $this->personalStats['sisa_cuti'] = max(0, 12 - $kuotaCuti);
            }
        }

        // 4. Mahasiswa Stats
        if ($user->hasRole('mahasiswa')) {
            $userDetail = $user->userDetail;
            $this->mahasiswaStats = [
                'kehadiran_total' => 0,
                'tugas_pending' => 0, // Placeholder for future academic module
                'ipk_terakhir' => 0, // Placeholder
            ];

            if ($userDetail) {
                $this->mahasiswaStats['kehadiran_total'] = \App\Models\Presensi::where('user_detail_id', $userDetail->id)->where('status', 'hadir')->count();
            }
        }
    }

    public function render()
    {
        return view('livewire.dashboard.index');
    }
}
