<?php

namespace App\Livewire\Dashboard\Profil;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    public function syncWithApi()
    {
        $token = session('sains_api_token');
        $synced = app(SainsApiService::class)->syncUserDetail(Auth::user(), $token);

        if ($synced['success']) {
            $this->dispatch('alert', ['type' => 'success', 'message' => $synced['message']]);
        } else {
            $this->dispatch('alert', ['type' => 'error', 'message' => $synced['message']]);
        }
    }

    public function render()
    {
        $user = Auth::user();
        $userDetail = $user->userDetail;
        
        $roleDetail = null;
        if ($userDetail) {
            if ($user->hasRole('dosen')) {
                $roleDetail = $userDetail->detailDosen;
            } elseif ($user->hasRole('pegawai')) {
                $roleDetail = $userDetail->detailPegawai;
            } elseif ($user->hasRole('mahasiswa')) {
                $roleDetail = $userDetail->detailMahasiswa;
            }
        }

        return view('livewire.dashboard.profil.index', [
            'userDetail' => $userDetail,
            'roleDetail' => $roleDetail,
            'role' => $user->roles->first()?->name,
            // Temporarily disable these or adjust if needed
            'riwayatPendidikan' => collect(), 
            'riwayatJabatan' => collect(),
        ]);
    }
}
