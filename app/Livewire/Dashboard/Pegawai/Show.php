<?php

namespace App\Livewire\Dashboard\Pegawai;

use Livewire\Component;
use App\Models\User;
use Livewire\Attributes\Layout;

#[Layout('layouts.dashboard')]
class Show extends Component
{
    public User $user;

    public function mount(User $user)
    {
        $this->user = $user->load([
            'userDetail.agama', 
            'userDetail.bank', 
            'userDetail.riwayatPendidikan', 
            'userDetail.riwayatJabatan.jabatan', 
            'userDetail.riwayatGolongan.golongan', 
            'userDetail.keluarga', 
            'userDetail.kontakDarurat',
            'userDetail.sertifikasi', 
            'userDetail.organisasi', 
            'userDetail.penghargaan', 
            'userDetail.sanksi'
        ]);
    }

    public function render()
    {
        $userDetail = $this->user->userDetail;
        $roleDetail = null;
        
        if ($userDetail) {
            if ($this->user->hasRole('dosen')) {
                $roleDetail = $userDetail->detailDosen()->with(['fakultas', 'prodi'])->first();
            } elseif ($this->user->hasRole('pegawai')) {
                $roleDetail = $userDetail->detailPegawai;
            } elseif ($this->user->hasRole('mahasiswa')) {
                $roleDetail = $userDetail->detailMahasiswa()->with(['fakultas', 'prodi'])->first();
            }
        }

        return view('livewire.dashboard.pegawai.show', [
            'userDetail' => $userDetail,
            'roleDetail' => $roleDetail,
            'role' => $this->user->roles->first()?->name,
        ]);
    }
}
