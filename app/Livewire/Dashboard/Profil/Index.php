<?php

namespace App\Livewire\Dashboard\Profil;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    public $nama_lengkap;
    public $nik;
    public $nidn;
    public $tempat_lahir;
    public $tanggal_lahir;
    public $jenis_kelamin;
    public $alamat_domisili;
    public $no_hp;

    public function mount()
    {
        $user = Auth::user();
        
        // If user already has a Pegawai record, populate the fields
        if ($user->pegawai_id) {
            $pegawai = Pegawai::find($user->pegawai_id);
            if ($pegawai) {
                $this->nama_lengkap = $pegawai->nama_lengkap;
                $this->nik = $pegawai->nik;
                $this->nidn = $pegawai->nidn;
                $this->tempat_lahir = $pegawai->tempat_lahir;
                $this->tanggal_lahir = $pegawai->tanggal_lahir;
                $this->jenis_kelamin = $pegawai->jenis_kelamin;
                $this->alamat_domisili = $pegawai->alamat_domisili;
                $this->no_hp = $pegawai->no_hp;
            }
        } else {
            // Default to user name
            $this->nama_lengkap = $user->name;
        }
    }

    public function simpanProfil()
    {
        $this->validate([
            'nama_lengkap' => 'required|string|max:150',
            'nik' => 'nullable|string|max:20',
            'nidn' => 'nullable|string|max:20',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'alamat_domisili' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $user = Auth::user();

        // Update or Create Pegawai
        $pegawai = Pegawai::updateOrCreate(
            ['id' => $user->pegawai_id],
            [
                'nama_lengkap' => $this->nama_lengkap,
                'nik' => $this->nik,
                'nidn' => $this->nidn,
                'tempat_lahir' => $this->tempat_lahir,
                'tanggal_lahir' => $this->tanggal_lahir,
                'jenis_kelamin' => $this->jenis_kelamin,
                'alamat_domisili' => $this->alamat_domisili,
                'no_hp' => $this->no_hp,
                // Assign minimal required fields if needed
            ]
        );

        // Link back to user if it's new
        if (!$user->pegawai_id) {
            $user->pegawai_id = $pegawai->id;
            $user->save();
        }

        session()->flash('success', 'Profil berhasil disimpan dan diperbarui.');
    }

    public function render()
    {
        return view('livewire.dashboard.profil.index');
    }
}
