<?php

namespace App\Livewire\Dashboard\Pegawai;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\DetailDosen;
use App\Models\DetailPegawai;
use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\Agama;
use Illuminate\Support\Facades\Log;

#[Layout('layouts.dashboard')]
class Edit extends Component
{
    public User $user;
    
    // User Core
    public $name;
    public $email;
    public $username;
    public $aktif;

    // User Detail
    public $nik;
    public $nama_lengkap;
    public $no_hp;
    public $jenis_kelamin;
    public $agama_id;
    public $tempat_lahir;
    public $tanggal_lahir;

    // Role specific
    public $role;
    // Dosen
    public $nidn;
    public $fakultas_id;
    public $prodi_id;
    // Pegawai
    public $nip;
    public $unit_kerja;
    public $divisi;

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'username' => 'required|string|max:255',
            'aktif' => 'boolean',
            'nik' => 'nullable|string|max:20',
            'nama_lengkap' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama_id' => 'nullable|exists:agama,id',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'nidn' => 'nullable|string|max:30',
            'fakultas_id' => 'nullable|exists:fakultas,id',
            'prodi_id' => 'nullable|exists:prodi,id',
            'nip' => 'nullable|string|max:30',
            'unit_kerja' => 'nullable|string|max:100',
            'divisi' => 'nullable|string|max:100',
        ];
    }

    public function mount(User $user)
    {
        $this->user = $user;
        $this->role = $user->roles->first()?->name;
        
        $this->name = $user->name;
        $this->email = $user->email;
        $this->username = $user->username;
        $this->aktif = (bool) $user->aktif;

        if ($user->userDetail) {
            $this->nik = $user->userDetail->nik;
            $this->nama_lengkap = $user->userDetail->nama_lengkap ?? $user->name;
            $this->no_hp = $user->userDetail->no_hp;
            $this->jenis_kelamin = $user->userDetail->jenis_kelamin;
            $this->agama_id = $user->userDetail->agama_id;
            $this->tempat_lahir = $user->userDetail->tempat_lahir;
            $this->tanggal_lahir = $user->userDetail->tanggal_lahir;

            if ($this->role == 'dosen' && $user->userDetail->detailDosen) {
                $this->nidn = $user->userDetail->detailDosen->nidn;
                $this->fakultas_id = $user->userDetail->detailDosen->fakultas_id;
                $this->prodi_id = $user->userDetail->detailDosen->prodi_id;
            } elseif ($this->role == 'pegawai' && $user->userDetail->detailPegawai) {
                $this->nip = $user->userDetail->detailPegawai->nip;
                $this->unit_kerja = $user->userDetail->detailPegawai->unit_kerja;
                $this->divisi = $user->userDetail->detailPegawai->divisi;
            }
        } else {
            $this->nama_lengkap = $user->name;
        }
    }

    public function save()
    {
        $this->validate();

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $this->user->update([
                'name' => $this->name,
                'email' => $this->email,
                'username' => $this->username,
                'aktif' => $this->aktif,
            ]);

            $userDetail = UserDetail::updateOrCreate(
                ['id' => $this->user->user_detail_id],
                [
                    'nama_lengkap' => $this->nama_lengkap,
                    'nik' => $this->nik,
                    'no_hp' => $this->no_hp,
                    'jenis_kelamin' => $this->jenis_kelamin,
                    'agama_id' => $this->agama_id,
                    'tempat_lahir' => $this->tempat_lahir,
                    'tanggal_lahir' => $this->tanggal_lahir,
                ]
            );

            if (!$this->user->user_detail_id) {
                $this->user->update(['user_detail_id' => $userDetail->id]);
            }

            if ($this->role == 'dosen') {
                DetailDosen::updateOrCreate(
                    ['user_detail_id' => $userDetail->id],
                    [
                        'nidn' => $this->nidn,
                        'fakultas_id' => $this->fakultas_id,
                        'prodi_id' => $this->prodi_id,
                    ]
                );
            } elseif ($this->role == 'pegawai') {
                DetailPegawai::updateOrCreate(
                    ['user_detail_id' => $userDetail->id],
                    [
                        'nip' => $this->nip,
                        'unit_kerja' => $this->unit_kerja,
                        'divisi' => $this->divisi,
                    ]
                );
            }

            \Illuminate\Support\Facades\DB::commit();

            session()->flash('success', 'Data pegawai berhasil diperbarui.');
            return redirect()->route('admin.pegawai.show', $this->user->id);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            Log::error("Error update pegawai manual: " . $e->getMessage());
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function render()
    {
        return view('livewire.dashboard.pegawai.edit', [
            'agamas' => Agama::all(),
            'fakultases' => Fakultas::where('aktif', true)->orderBy('nama')->get(),
            'prodis' => $this->fakultas_id ? Prodi::where('fakultas_id', $this->fakultas_id)->orderBy('nama')->get() : collect(),
        ]);
    }
}
