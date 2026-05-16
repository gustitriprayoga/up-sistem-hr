<?php

namespace App\Livewire\Dashboard\Profil;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.dashboard')]
class Show extends Component
{
    public function render()
    {
        $user = Auth::user();
        $userDetail = $user->userDetail()->with([
            'agama', 'bank', 'riwayatPendidikan', 'riwayatJabatan.jabatan', 
            'riwayatGolongan.golongan', 'keluarga', 'kontakDarurat',
            'sertifikasi', 'organisasi', 'penghargaan', 'sanksi'
        ])->first();
        
        $roleDetail = null;
        if ($userDetail) {
            if ($user->hasRole('dosen')) {
                $roleDetail = $userDetail->detailDosen()->with(['fakultas', 'prodi'])->first();
            } elseif ($user->hasRole('pegawai')) {
                $roleDetail = $userDetail->detailPegawai;
            } elseif ($user->hasRole('mahasiswa')) {
                $roleDetail = $userDetail->detailMahasiswa()->with(['fakultas', 'prodi'])->first();
            }
        }

        return view('livewire.dashboard.profil.show', [
            'userDetail' => $userDetail,
            'roleDetail' => $roleDetail,
            'role' => $user->roles->first()?->name,
        ]);
    }
}
