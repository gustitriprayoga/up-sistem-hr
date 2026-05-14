<?php

namespace App\Livewire\Dashboard\Profil;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    public function render()
    {
        $pegawai = Auth::user()->pegawai;
        return view('livewire.dashboard.profil.index', [
            'pegawai' => $pegawai,
            'riwayatPendidikan' => $pegawai ? $pegawai->riwayatPendidikan()->with('tingkatPendidikan')->get() : collect(),
            'riwayatJabatan' => $pegawai ? $pegawai->riwayatJabatan()->with('jabatan')->get() : collect(),
        ]);
    }
}
