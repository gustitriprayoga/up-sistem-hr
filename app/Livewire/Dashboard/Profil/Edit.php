<?php

namespace App\Livewire\Dashboard\Profil;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Pegawai;
use App\Models\Agama;
use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\Jabatan;
use App\Models\Golongan;
use App\Models\StatusKepegawaian;
use App\Models\Bank;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

#[Layout('layouts.dashboard')]
class Edit extends Component
{
    public function render()
    {
        $user = Auth::user();
        $pegawai = $user->pegawai;

        return view('livewire.dashboard.profil.edit.index', [
            'pegawai' => $pegawai,
            'agamas' => Agama::all(),
            'fakultases' => Fakultas::where('aktif', true)->orderBy('nama')->get(),
            'prodis' => $pegawai && $pegawai->fakultas_id ? Prodi::where('fakultas_id', $pegawai->fakultas_id)->where('aktif', true)->orderBy('nama')->get() : collect(),
            'jabatans' => Jabatan::where('aktif', true)->orderBy('nama')->get(),
            'golongans' => Golongan::orderBy('kode')->get(),
            'status_pegawais' => StatusKepegawaian::orderBy('nama')->get(),
            'banks' => Bank::orderBy('nama')->get(),
        ]);
    }
}
