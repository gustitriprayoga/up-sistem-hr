<?php

namespace App\Livewire\Dashboard\Profil;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\RiwayatPendidikan;
use App\Models\RiwayatJabatan;
use App\Models\RiwayatGolongan;
use App\Models\KeluargaUser;
use App\Models\KontakDaruratUser;
use App\Models\RiwayatSertifikasi;
use App\Models\RiwayatOrganisasi;
use App\Models\Penghargaan;
use App\Models\Jabatan;
use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\Golongan;
use App\Models\Pendidikan;
use Illuminate\Support\Facades\Auth;

use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.dashboard')]
class Riwayat extends Component
{
    use WithFileUploads;

    public $activeTab = 'pendidikan';
    public $userDetailId;

    // Form states
    public $editingId = null;
    public $isAdding = false;

    // Common Fields
    public $nama, $no_sk, $tanggal_sk, $tanggal_mulai, $tanggal_selesai, $keterangan;
    public $file_upload, $existing_file;

    // Pendidikan Specific
    public $pendidikan_id, $nama_institusi, $jurusan, $gelar, $tahun_masuk, $tahun_lulus, $ipk, $pendidikan_terakhir;

    // Jabatan Specific
    public $jabatan_id, $fakultas_id, $prodi_id, $unit_kerja_non_akademik;

    // Golongan Specific
    public $golongan_id, $jenis_kenaikan;

    // Keluarga Specific
    public $nik, $hubungan, $jenis_kelamin, $tanggal_lahir, $pekerjaan, $tanggungan;

    // Kontak & Organisasi Specific
    public $no_hp, $jabatan_organisasi;

    // Sertifikasi & Penghargaan Specific
    public $penerbit, $tanggal_terbit, $tanggal_kadaluarsa, $no_sertifikat, $jenis_penghargaan, $pemberi;

    protected $queryString = ['activeTab' => ['as' => 'tab']];

    public function mount()
    {
        $user = Auth::user();
        if (!$user->user_detail_id) {
            return redirect()->route('profil.edit')->with('error', 'Silakan lengkapi data profil dasar terlebih dahulu.');
        }
        $this->userDetailId = $user->user_detail_id;
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'editingId', 'isAdding', 
            'nama', 'no_sk', 'tanggal_sk', 'tanggal_mulai', 'tanggal_selesai', 'keterangan',
            'file_upload', 'existing_file',
            'pendidikan_id', 'nama_institusi', 'jurusan', 'gelar', 'tahun_masuk', 'tahun_lulus', 'ipk', 'pendidikan_terakhir',
            'jabatan_id', 'fakultas_id', 'prodi_id', 'unit_kerja_non_akademik',
            'golongan_id', 'jenis_kenaikan',
            'nik', 'hubungan', 'jenis_kelamin', 'tanggal_lahir', 'pekerjaan', 'tanggungan',
            'no_hp', 'jabatan_organisasi',
            'penerbit', 'tanggal_terbit', 'tanggal_kadaluarsa', 'no_sertifikat',
            'jenis_penghargaan', 'pemberi'
        ]);
    }

    public function saveData()
    {
        $this->validateData();

        switch ($this->activeTab) {
            case 'pendidikan':
                RiwayatPendidikan::updateOrCreate(['id' => $this->editingId], [
                    'user_detail_id' => $this->userDetailId,
                    'pendidikan_id' => $this->pendidikan_id,
                    'nama_institusi' => $this->nama_institusi,
                    'jurusan' => $this->jurusan,
                    'gelar' => $this->gelar,
                    'tahun_masuk' => $this->tahun_masuk,
                    'tahun_lulus' => $this->tahun_lulus,
                    'ipk' => $this->ipk,
                    'pendidikan_terakhir' => $this->pendidikan_terakhir ?? false,
                    'ijazah_file' => $this->file_upload ? $this->file_upload->store('riwayat/pendidikan', 'public') : $this->existing_file,
                ]);
                break;
            case 'jabatan':
                RiwayatJabatan::updateOrCreate(['id' => $this->editingId], [
                    'user_detail_id' => $this->userDetailId,
                    'jabatan_id' => $this->jabatan_id,
                    'fakultas_id' => $this->fakultas_id,
                    'prodi_id' => $this->prodi_id,
                    'unit_kerja_non_akademik' => $this->unit_kerja_non_akademik,
                    'tanggal_mulai' => $this->tanggal_mulai,
                    'tanggal_selesai' => $this->tanggal_selesai,
                    'no_sk' => $this->no_sk,
                    'tanggal_sk' => $this->tanggal_sk,
                    'file_sk' => $this->file_upload ? $this->file_upload->store('riwayat/jabatan', 'public') : $this->existing_file,
                    'keterangan' => $this->keterangan,
                ]);
                break;
            case 'golongan':
                RiwayatGolongan::updateOrCreate(['id' => $this->editingId], [
                    'user_detail_id' => $this->userDetailId,
                    'golongan_id' => $this->golongan_id,
                    'jenis_kenaikan' => $this->jenis_kenaikan,
                    'tanggal_mulai' => $this->tanggal_mulai,
                    'tanggal_selesai' => $this->tanggal_selesai,
                    'no_sk' => $this->no_sk,
                    'tanggal_sk' => $this->tanggal_sk,
                    'file_sk' => $this->file_upload ? $this->file_upload->store('riwayat/golongan', 'public') : $this->existing_file,
                ]);
                break;
            case 'keluarga':
                KeluargaUser::updateOrCreate(['id' => $this->editingId], [
                    'user_detail_id' => $this->userDetailId,
                    'nama' => $this->nama,
                    'nik' => $this->nik,
                    'hubungan' => $this->hubungan,
                    'jenis_kelamin' => $this->jenis_kelamin,
                    'tanggal_lahir' => $this->tanggal_lahir,
                    'pekerjaan' => $this->pekerjaan,
                    'tanggungan' => $this->tanggungan ?? false,
                ]);
                break;
            case 'kontak':
                KontakDaruratUser::updateOrCreate(['id' => $this->editingId], [
                    'user_detail_id' => $this->userDetailId,
                    'nama' => $this->nama,
                    'hubungan' => $this->hubungan,
                    'no_hp' => $this->no_hp,
                    'alamat' => $this->keterangan,
                ]);
                break;
            case 'sertifikasi':
                RiwayatSertifikasi::updateOrCreate(['id' => $this->editingId], [
                    'user_detail_id' => $this->userDetailId,
                    'nama_sertifikasi' => $this->nama,
                    'penerbit' => $this->penerbit,
                    'tanggal_terbit' => $this->tanggal_terbit,
                    'tanggal_kadaluarsa' => $this->tanggal_kadaluarsa,
                    'no_sertifikat' => $this->no_sertifikat,
                    'file_sertifikat' => $this->file_upload ? $this->file_upload->store('riwayat/sertifikasi', 'public') : $this->existing_file,
                ]);
                break;
            case 'organisasi':
                RiwayatOrganisasi::updateOrCreate(['id' => $this->editingId], [
                    'user_detail_id' => $this->userDetailId,
                    'nama_organisasi' => $this->nama,
                    'jabatan' => $this->jabatan_organisasi,
                    'tanggal_mulai' => $this->tanggal_mulai,
                    'tanggal_selesai' => $this->tanggal_selesai,
                    'keterangan' => $this->keterangan,
                ]);
                break;
            case 'penghargaan':
                Penghargaan::updateOrCreate(['id' => $this->editingId], [
                    'user_detail_id' => $this->userDetailId,
                    'jenis' => $this->jenis_penghargaan,
                    'nama' => $this->nama,
                    'pemberi' => $this->pemberi,
                    'tanggal' => $this->tanggal_mulai,
                    'keterangan' => $this->keterangan,
                    'file_sk' => $this->file_upload ? $this->file_upload->store('riwayat/penghargaan', 'public') : $this->existing_file,
                ]);
                break;
        }

        $this->resetForm();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Data berhasil disimpan.']);
    }

    protected function validateData()
    {
        $rules = [
            'pendidikan' => ['nama_institusi' => 'required', 'pendidikan_id' => 'required'],
            'jabatan' => ['jabatan_id' => 'required', 'tanggal_mulai' => 'required'],
            'golongan' => ['golongan_id' => 'required', 'tanggal_mulai' => 'required'],
            'keluarga' => ['nama' => 'required', 'hubungan' => 'required'],
            'kontak' => ['nama' => 'required', 'hubungan' => 'required', 'no_hp' => 'required'],
            'sertifikasi' => ['nama' => 'required', 'penerbit' => 'required'],
            'organisasi' => ['nama' => 'required', 'jabatan_organisasi' => 'required', 'tanggal_mulai' => 'required'],
            'penghargaan' => ['nama' => 'required', 'pemberi' => 'required', 'tanggal_mulai' => 'required'],
        ];

        // Add file validation if upload exists
        if ($this->file_upload) {
            $rules[$this->activeTab]['file_upload'] = 'nullable|file|max:2048|mimes:pdf,jpg,jpeg,png';
        }

        $this->validate($rules[$this->activeTab] ?? []);
    }

    public function deleteData($model, $id)
    {
        $className = "App\\Models\\" . $model;
        $className::destroy($id);
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Data berhasil dihapus.']);
    }

    public function editPendidikan($id)
    {
        $data = RiwayatPendidikan::findOrFail($id);
        $this->editingId = $id;
        $this->isAdding = true;
        $this->pendidikan_id = $data->pendidikan_id;
        $this->nama_institusi = $data->nama_institusi;
        $this->jurusan = $data->jurusan;
        $this->gelar = $data->gelar;
        $this->tahun_masuk = $data->tahun_masuk;
        $this->tahun_lulus = $data->tahun_lulus;
        $this->ipk = $data->ipk;
        $this->pendidikan_terakhir = $data->pendidikan_terakhir;
        $this->existing_file = $data->ijazah_file;
    }

    public function editJabatan($id)
    {
        $data = RiwayatJabatan::findOrFail($id);
        $this->editingId = $id;
        $this->isAdding = true;
        $this->jabatan_id = $data->jabatan_id;
        $this->fakultas_id = $data->fakultas_id;
        $this->prodi_id = $data->prodi_id;
        $this->unit_kerja_non_akademik = $data->unit_kerja_non_akademik;
        $this->tanggal_mulai = $data->tanggal_mulai;
        $this->tanggal_selesai = $data->tanggal_selesai;
        $this->no_sk = $data->no_sk;
        $this->tanggal_sk = $data->tanggal_sk;
        $this->keterangan = $data->keterangan;
        $this->existing_file = $data->file_sk;
    }

    public function editGolongan($id)
    {
        $data = RiwayatGolongan::findOrFail($id);
        $this->editingId = $id;
        $this->isAdding = true;
        $this->golongan_id = $data->golongan_id;
        $this->jenis_kenaikan = $data->jenis_kenaikan;
        $this->tanggal_mulai = $data->tanggal_mulai;
        $this->tanggal_selesai = $data->tanggal_selesai;
        $this->no_sk = $data->no_sk;
        $this->tanggal_sk = $data->tanggal_sk;
        $this->existing_file = $data->file_sk;
    }

    public function editKeluarga($id)
    {
        $data = KeluargaUser::findOrFail($id);
        $this->editingId = $id;
        $this->isAdding = true;
        $this->nama = $data->nama;
        $this->nik = $data->nik;
        $this->hubungan = $data->hubungan;
        $this->jenis_kelamin = $data->jenis_kelamin;
        $this->tanggal_lahir = $data->tanggal_lahir;
        $this->pekerjaan = $data->pekerjaan;
        $this->tanggungan = $data->tanggungan;
    }

    public function editKontak($id)
    {
        $data = KontakDaruratUser::findOrFail($id);
        $this->editingId = $id;
        $this->isAdding = true;
        $this->nama = $data->nama;
        $this->hubungan = $data->hubungan;
        $this->no_hp = $data->no_hp;
        $this->keterangan = $data->alamat;
    }

    public function editSertifikasi($id)
    {
        $data = RiwayatSertifikasi::findOrFail($id);
        $this->editingId = $id;
        $this->isAdding = true;
        $this->nama = $data->nama_sertifikasi;
        $this->penerbit = $data->penerbit;
        $this->tanggal_terbit = $data->tanggal_terbit;
        $this->tanggal_kadaluarsa = $data->tanggal_kadaluarsa;
        $this->no_sertifikat = $data->no_sertifikat;
        $this->existing_file = $data->file_sertifikat;
    }

    public function editOrganisasi($id)
    {
        $data = RiwayatOrganisasi::findOrFail($id);
        $this->editingId = $id;
        $this->isAdding = true;
        $this->nama = $data->nama_organisasi;
        $this->jabatan_organisasi = $data->jabatan; 
        $this->tanggal_mulai = $data->tanggal_mulai;
        $this->tanggal_selesai = $data->tanggal_selesai;
        $this->keterangan = $data->keterangan;
    }

    public function editPenghargaan($id)
    {
        $data = Penghargaan::findOrFail($id);
        $this->editingId = $id;
        $this->isAdding = true;
        $this->nama = $data->nama;
        $this->jenis_penghargaan = $data->jenis;
        $this->pemberi = $data->pemberi;
        $this->tanggal_mulai = $data->tanggal;
        $this->keterangan = $data->keterangan;
        $this->existing_file = $data->file_sk;
    }

    public function render()
    {
        return view('livewire.dashboard.profil.riwayat', [
            'pendidikans' => Pendidikan::all(),
            'jabatans' => Jabatan::all(),
            'fakultases' => Fakultas::all(),
            'prodis' => Prodi::all(),
            'golongans' => Golongan::all(),
            'listRiwayatPendidikan' => RiwayatPendidikan::where('user_detail_id', $this->userDetailId)->get(),
            'listRiwayatJabatan' => RiwayatJabatan::where('user_detail_id', $this->userDetailId)->with('jabatan')->get(),
            'listRiwayatGolongan' => RiwayatGolongan::where('user_detail_id', $this->userDetailId)->with('golongan')->get(),
            'listKeluarga' => KeluargaUser::where('user_detail_id', $this->userDetailId)->get(),
            'listKontak' => KontakDaruratUser::where('user_detail_id', $this->userDetailId)->get(),
            'listSertifikasi' => RiwayatSertifikasi::where('user_detail_id', $this->userDetailId)->get(),
            'listOrganisasi' => RiwayatOrganisasi::where('user_detail_id', $this->userDetailId)->get(),
            'listPenghargaan' => Penghargaan::where('user_detail_id', $this->userDetailId)->get(),
        ]);
    }
}
