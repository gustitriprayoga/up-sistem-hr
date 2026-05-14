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

#[Layout('layouts.dashboard')]
class Edit extends Component
{
    public $pegawai_id, $nama, $nama_panggilan, $nik, $tempat_lahir, $tanggal_lahir;
    public $jenis_kelamin, $agama_id, $status_perkawinan, $jumlah_tanggungan;
    public $no_hp, $no_telepon, $email, $email_kampus, $alamat_ktp, $alamat_domisili, $kode_pos;
    public $provinsi_id, $provinsi, $kabupaten_id, $kabupaten, $kecamatan_id, $kecamatan, $kelurahan_id, $kelurahan;
    public $nip, $nidn, $npwp, $bpjs_kes, $bpjs_tk;
    public $jabatan_id, $fakultas_id, $prodi_id, $unit_kerja_non_akademik, $divisi;
    public $golongan_id, $status_kepegawaian_id, $tanggal_masuk;
    public $bank_id, $no_rekening, $nama_rekening;

    protected function rules()
    {
        return [
            'nama' => 'required|string|max:150',
            'nik' => 'nullable|numeric|digits:16',
            'nip' => 'nullable|string|max:30',
            'nidn' => 'nullable|string|max:20',
            'email_kampus' => 'nullable|email|max:100',
            'email' => 'nullable|email|max:100',
            'no_hp' => 'nullable|numeric|max_digits:20',
            'npwp' => 'nullable|string|max:20',
            'bpjs_kes' => 'nullable|string|max:30',
            'bpjs_tk' => 'nullable|string|max:30',
        ];
    }

    public function mount()
    {
        $pegawai = Auth::user()->pegawai;
        if ($pegawai) {
            $this->pegawai_id = $pegawai->id;
            $this->nama = $pegawai->nama_lengkap;
            $this->nama_panggilan = $pegawai->nama_panggilan;
            $this->nik = $pegawai->nik;
            $this->tempat_lahir = $pegawai->tempat_lahir;
            $this->tanggal_lahir = $pegawai->tanggal_lahir;
            $this->jenis_kelamin = $pegawai->jenis_kelamin;
            $this->agama_id = $pegawai->agama_id;
            $this->status_perkawinan = $pegawai->status_perkawinan;
            $this->jumlah_tanggungan = $pegawai->jumlah_tanggungan;
            $this->no_hp = $pegawai->no_hp;
            $this->no_telepon = $pegawai->no_telepon;
            $this->email = $pegawai->email;
            $this->email_kampus = $pegawai->email_kampus;
            $this->alamat_ktp = $pegawai->alamat_ktp;
            $this->alamat_domisili = $pegawai->alamat_domisili;
            $this->kode_pos = $pegawai->kode_pos;
            $this->provinsi_id = $pegawai->provinsi_id;
            $this->provinsi = $pegawai->provinsi;
            $this->kabupaten_id = $pegawai->kabupaten_id;
            $this->kabupaten = $pegawai->kabupaten;
            $this->kecamatan_id = $pegawai->kecamatan_id;
            $this->kecamatan = $pegawai->kecamatan;
            $this->kelurahan_id = $pegawai->kelurahan_id;
            $this->kelurahan = $pegawai->kelurahan;
            $this->nip = $pegawai->nip;
            $this->nidn = $pegawai->nidn;
            $this->npwp = $pegawai->npwp;
            $this->bpjs_kes = $pegawai->bpjs_kes;
            $this->bpjs_tk = $pegawai->bpjs_tk;
            $this->jabatan_id = $pegawai->jabatan_id;
            $this->fakultas_id = $pegawai->fakultas_id;
            $this->prodi_id = $pegawai->prodi_id;
            $this->unit_kerja_non_akademik = $pegawai->unit_kerja_non_akademik;
            $this->divisi = $pegawai->divisi;
            $this->golongan_id = $pegawai->golongan_id;
            $this->status_kepegawaian_id = $pegawai->status_kepegawaian_id;
            $this->tanggal_masuk = $pegawai->tanggal_masuk;
            $this->bank_id = $pegawai->bank_id;
            $this->no_rekening = $pegawai->no_rekening;
            $this->nama_rekening = $pegawai->nama_rekening;
        } else {
            $this->nama = Auth::user()->name;
            $this->email_kampus = Auth::user()->email;
        }
    }

    public function simpanProfil()
    {
        $this->validate();

        $pegawai = Pegawai::updateOrCreate(
            ['id' => $this->pegawai_id],
            [
                'nama_lengkap' => $this->nama,
                'nama_panggilan' => $this->nama_panggilan,
                'nik' => $this->nik,
                'tempat_lahir' => $this->tempat_lahir,
                'tanggal_lahir' => $this->tanggal_lahir,
                'jenis_kelamin' => $this->jenis_kelamin,
                'agama_id' => $this->agama_id,
                'status_perkawinan' => $this->status_perkawinan,
                'jumlah_tanggungan' => $this->jumlah_tanggungan,
                'no_hp' => $this->no_hp,
                'no_telepon' => $this->no_telepon,
                'email' => $this->email,
                'email_kampus' => $this->email_kampus,
                'alamat_ktp' => $this->alamat_ktp,
                'alamat_domisili' => $this->alamat_domisili,
                'kode_pos' => $this->kode_pos,
                'provinsi_id' => $this->provinsi_id,
                'provinsi' => $this->provinsi,
                'kabupaten_id' => $this->kabupaten_id,
                'kabupaten' => $this->kabupaten,
                'kecamatan_id' => $this->kecamatan_id,
                'kecamatan' => $this->kecamatan,
                'kelurahan_id' => $this->kelurahan_id,
                'kelurahan' => $this->kelurahan,
                'nip' => $this->nip,
                'nidn' => $this->nidn,
                'npwp' => $this->npwp,
                'bpjs_kes' => $this->bpjs_kes,
                'bpjs_tk' => $this->bpjs_tk,
                'jabatan_id' => $this->jabatan_id,
                'fakultas_id' => $this->fakultas_id,
                'prodi_id' => $this->prodi_id,
                'unit_kerja_non_akademik' => $this->unit_kerja_non_akademik,
                'divisi' => $this->divisi,
                'golongan_id' => $this->golongan_id,
                'status_kepegawaian_id' => $this->status_kepegawaian_id,
                'tanggal_masuk' => $this->tanggal_masuk,
                'bank_id' => $this->bank_id,
                'no_rekening' => $this->no_rekening,
                'nama_rekening' => $this->nama_rekening,
            ]
        );

        if (!Auth::user()->pegawai_id) {
            Auth::user()->update(['pegawai_id' => $pegawai->id]);
        }

        $this->dispatch('alert', ['type' => 'success', 'message' => 'Profil berhasil diperbarui']);
    }

    public function render()
    {
        return view('livewire.dashboard.profil.edit.index', [
            'agamas' => Agama::all(),
            'fakultases' => Fakultas::where('aktif', true)->orderBy('nama')->get(),
            'prodis' => $this->fakultas_id ? Prodi::where('fakultas_id', $this->fakultas_id)->orderBy('nama')->get() : collect(),
            'jabatans' => Jabatan::all(),
            'golongans' => Golongan::all(),
            'status_pegawais' => StatusKepegawaian::all(),
            'banks' => Bank::all(),
        ]);
    }
}
