<?php

namespace App\Livewire\Dashboard\Profil;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\UserDetail;
use App\Models\DetailDosen;
use App\Models\DetailPegawai;
use App\Models\DetailMahasiswa;
use App\Models\Agama;
use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\Jabatan;
use App\Models\Golongan;
use App\Models\StatusKepegawaian;
use App\Models\Bank;
use Illuminate\Support\Facades\Auth;
use App\Services\SainsApiService;
use Illuminate\Support\Facades\Log;
use Livewire\WithFileUploads;

#[Layout('layouts.dashboard')]
class Edit extends Component
{
    use WithFileUploads;

    public $user_detail_id, $nama, $nama_panggilan, $nik, $no_kk, $tempat_lahir, $tanggal_lahir;
    public $jenis_kelamin, $agama_id, $status_perkawinan, $jumlah_tanggungan;
    public $no_hp, $no_telepon, $email, $email_kampus, $alamat_ktp, $alamat_domisili, $kode_pos;
    public $provinsi_id, $provinsi, $kabupaten_id, $kabupaten, $kecamatan_id, $kecamatan, $kelurahan_id, $kelurahan;
    public $npwp, $bpjs_kes, $bpjs_tk;
    public $bank_id, $no_rekening, $nama_rekening;

    // Document Files
    public $file_ktp, $file_kk, $file_npwp, $file_bpjs_kes, $file_bpjs_tk;
    public $existing_file_ktp, $existing_file_kk, $existing_file_npwp, $existing_file_bpjs_kes, $existing_file_bpjs_tk;

    // Region Data
    public $list_provinsi = [], $list_kabupaten = [], $list_kecamatan = [], $list_kelurahan = [];

    // Role specific fields
    public $role;
    public $nidn, $fakultas_id, $prodi_id; // Dosen
    public $nip, $jabatan_struktural, $jabatan_fungsional, $unit_kerja, $divisi; // Pegawai
    public $nim, $semester, $status_mahasiswa, $sks; // Mahasiswa

    protected function rules()
    {
        $rules = [
            'nama' => 'required|string|max:150',
            'nik' => 'required|max:20',
            'no_kk' => 'required|max:20',
            'email_kampus' => 'nullable|max:100',
            'email' => 'required|email|max:100',
            'no_hp' => 'required|max:20',
            'npwp' => 'nullable|max:20',
            'bpjs_kes' => 'nullable|max:30',
            'bpjs_tk' => 'nullable|max:30',
        ];

        // Document validations
        $documents = [
            'file_ktp' => $this->existing_file_ktp,
            'file_kk' => $this->existing_file_kk,
            'file_npwp' => $this->existing_file_npwp,
            'file_bpjs_kes' => $this->existing_file_bpjs_kes,
            'file_bpjs_tk' => $this->existing_file_bpjs_tk,
        ];

        foreach ($documents as $field => $existing) {
            if ($existing) {
                $rules[$field] = 'nullable|file|max:2048|mimes:pdf,jpg,jpeg,png';
            } else {
                // If it's NPWP or BPJS, it might only be mandatory if the number is filled?
                // But the user said "bersifat wajib", so I'll make them mandatory.
                $rules[$field] = 'required|file|max:2048|mimes:pdf,jpg,jpeg,png';
            }
        }

        return $rules;
    }

    public function mount()
    {
        $user = Auth::user();
        $this->role = $user->roles->first()?->name;
        $userDetail = $user->userDetail;

        // Initial regions
        $this->fetchProvinsi();

        if ($userDetail) {
            $this->user_detail_id = $userDetail->id;
            $this->nama = $userDetail->nama_lengkap;
            $this->nama_panggilan = $userDetail->nama_panggilan;
            $this->nik = $userDetail->nik;
            $this->no_kk = $userDetail->no_kk;
            $this->tempat_lahir = $userDetail->tempat_lahir;
            $this->tanggal_lahir = $userDetail->tanggal_lahir;
            $this->jenis_kelamin = $userDetail->jenis_kelamin;
            $this->agama_id = $userDetail->agama_id;
            $this->status_perkawinan = $userDetail->status_perkawinan;
            $this->jumlah_tanggungan = $userDetail->jumlah_tanggungan;
            $this->no_hp = $userDetail->no_hp;
            $this->no_telepon = $userDetail->no_telepon;
            $this->email = $userDetail->email;
            $this->email_kampus = $userDetail->email_kampus;
            $this->alamat_ktp = $userDetail->alamat_ktp;
            $this->alamat_domisili = $userDetail->alamat_domisili;
            $this->kode_pos = $userDetail->kode_pos;
            $this->provinsi_id = $userDetail->provinsi_id;
            $this->provinsi = $userDetail->provinsi;
            $this->kabupaten_id = $userDetail->kabupaten_id;
            $this->kabupaten = $userDetail->kabupaten;
            $this->kecamatan_id = $userDetail->kecamatan_id;
            $this->kecamatan = $userDetail->kecamatan;
            $this->kelurahan_id = $userDetail->kelurahan_id;
            $this->kelurahan = $userDetail->kelurahan;
            $this->npwp = $userDetail->npwp;
            $this->bpjs_kes = $userDetail->bpjs_kes;
            $this->bpjs_tk = $userDetail->bpjs_tk;
            $this->bank_id = $userDetail->bank_id;
            $this->no_rekening = $userDetail->no_rekening;
            $this->nama_rekening = $userDetail->nama_rekening;

            // Existing Files
            $this->existing_file_ktp = $userDetail->file_ktp;
            $this->existing_file_kk = $userDetail->file_kk;
            $this->existing_file_npwp = $userDetail->file_npwp;
            $this->existing_file_bpjs_kes = $userDetail->file_bpjs_kes;
            $this->existing_file_bpjs_tk = $userDetail->file_bpjs_tk;

            // Load role specific data
            if ($this->role == 'dosen' && $userDetail->detailDosen) {
                $this->nidn = $userDetail->detailDosen->nidn;
                $this->fakultas_id = $userDetail->detailDosen->fakultas_id;
                $this->prodi_id = $userDetail->detailDosen->prodi_id;
            } elseif ($this->role == 'pegawai' && $userDetail->detailPegawai) {
                $this->nip = $userDetail->detailPegawai->nip;
                $this->jabatan_struktural = $userDetail->detailPegawai->jabatan_struktural;
                $this->jabatan_fungsional = $userDetail->detailPegawai->jabatan_fungsional;
                $this->unit_kerja = $userDetail->detailPegawai->unit_kerja;
                $this->divisi = $userDetail->detailPegawai->divisi;
            } elseif ($this->role == 'mahasiswa' && $userDetail->detailMahasiswa) {
                $this->nim = $userDetail->detailMahasiswa->nim;
                $this->fakultas_id = $userDetail->detailMahasiswa->fakultas_id;
                $this->prodi_id = $userDetail->detailMahasiswa->prodi_id;
                $this->semester = $userDetail->detailMahasiswa->semester;
                $this->status_mahasiswa = $userDetail->detailMahasiswa->status;
                $this->sks = $userDetail->detailMahasiswa->sks;
            }

            // Load existing region lists
            if ($this->provinsi_id) $this->fetchKabupaten();
            if ($this->kabupaten_id) $this->fetchKecamatan();
            if ($this->kecamatan_id) $this->fetchKelurahan();
        } else {
            $this->nama = $user->name;
            $this->email_kampus = $user->email;
        }
    }

    public function fetchProvinsi()
    {
        try {
            $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->timeout(10)
                ->get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
            
            if ($response->successful()) {
                $this->list_provinsi = $response->json() ?? [];
                Log::info("Region API: Loaded " . count($this->list_provinsi) . " provinces");
            } else {
                Log::error("Region API: Failed to fetch provinces. Status: " . $response->status());
            }
        } catch (\Exception $e) { 
            Log::error("Region API Error (Prov): " . $e->getMessage());
            $this->list_provinsi = []; 
        }
    }

    public function updatedProvinsiId($value)
    {
        $this->provinsi = collect($this->list_provinsi)->firstWhere('id', $value)['name'] ?? null;
        $this->kabupaten_id = null;
        $this->kabupaten = null;
        $this->list_kabupaten = [];
        $this->kecamatan_id = null;
        $this->kecamatan = null;
        $this->list_kecamatan = [];
        $this->kelurahan_id = null;
        $this->kelurahan = null;
        $this->list_kelurahan = [];
        
        if ($value) $this->fetchKabupaten();
    }

    public function fetchKabupaten()
    {
        if (!$this->provinsi_id) return;
        try {
            $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->timeout(10)
                ->get("https://www.emsifa.com/api-wilayah-indonesia/api/regencies/{$this->provinsi_id}.json");
            
            if ($response->successful()) {
                $this->list_kabupaten = $response->json() ?? [];
            }
        } catch (\Exception $e) { 
            Log::error("Region API Error (Kab): " . $e->getMessage());
            $this->list_kabupaten = []; 
        }
    }

    public function updatedKabupatenId($value)
    {
        $this->kabupaten = collect($this->list_kabupaten)->firstWhere('id', $value)['name'] ?? null;
        $this->kecamatan_id = null;
        $this->kecamatan = null;
        $this->list_kecamatan = [];
        $this->kelurahan_id = null;
        $this->kelurahan = null;
        $this->list_kelurahan = [];

        if ($value) $this->fetchKecamatan();
    }

    public function fetchKecamatan()
    {
        if (!$this->kabupaten_id) return;
        try {
            $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->timeout(10)
                ->get("https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$this->kabupaten_id}.json");
            
            if ($response->successful()) {
                $this->list_kecamatan = $response->json() ?? [];
            }
        } catch (\Exception $e) { 
            Log::error("Region API Error (Kec): " . $e->getMessage());
            $this->list_kecamatan = []; 
        }
    }

    public function updatedKecamatanId($value)
    {
        $this->kecamatan = collect($this->list_kecamatan)->firstWhere('id', $value)['name'] ?? null;
        $this->kelurahan_id = null;
        $this->kelurahan = null;
        $this->list_kelurahan = [];

        if ($value) $this->fetchKelurahan();
    }

    public function fetchKelurahan()
    {
        if (!$this->kecamatan_id) return;
        try {
            $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->timeout(10)
                ->get("https://www.emsifa.com/api-wilayah-indonesia/api/villages/{$this->kecamatan_id}.json");
            
            if ($response->successful()) {
                $this->list_kelurahan = $response->json() ?? [];
            }
        } catch (\Exception $e) { 
            Log::error("Region API Error (Kel): " . $e->getMessage());
            $this->list_kelurahan = []; 
        }
    }

    public function updatedKelurahanId($value)
    {
        $this->kelurahan = collect($this->list_kelurahan)->firstWhere('id', $value)['name'] ?? null;
    }

    public function simpanProfil()
    {
        $this->validate();

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $userDetail = UserDetail::updateOrCreate(
                ['id' => $this->user_detail_id],
                [
                    'nama_lengkap' => $this->nama,
                    'nama_panggilan' => $this->nama_panggilan,
                    'nik' => $this->nik,
                    'no_kk' => $this->no_kk,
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
                    'npwp' => $this->npwp,
                    'bpjs_kes' => $this->bpjs_kes,
                    'bpjs_tk' => $this->bpjs_tk,
                    'bank_id' => $this->bank_id,
                    'no_rekening' => $this->no_rekening,
                    'nama_rekening' => $this->nama_rekening,
                    'file_ktp' => $this->file_ktp ? $this->file_ktp->store('documents/ktp', 'public') : $this->existing_file_ktp,
                    'file_kk' => $this->file_kk ? $this->file_kk->store('documents/kk', 'public') : $this->existing_file_kk,
                    'file_npwp' => $this->file_npwp ? $this->file_npwp->store('documents/npwp', 'public') : $this->existing_file_npwp,
                    'file_bpjs_kes' => $this->file_bpjs_kes ? $this->file_bpjs_kes->store('documents/bpjs_kes', 'public') : $this->existing_file_bpjs_kes,
                    'file_bpjs_tk' => $this->file_bpjs_tk ? $this->file_bpjs_tk->store('documents/bpjs_tk', 'public') : $this->existing_file_bpjs_tk,
                ]
            );

            if (!Auth::user()->user_detail_id) {
                Auth::user()->update(['user_detail_id' => $userDetail->id]);
            }

            // Save role specific detail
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
                        'jabatan_struktural' => $this->jabatan_struktural,
                        'jabatan_fungsional' => $this->jabatan_fungsional,
                        'unit_kerja' => $this->unit_kerja,
                        'divisi' => $this->divisi,
                    ]
                );
            } elseif ($this->role == 'mahasiswa') {
                DetailMahasiswa::updateOrCreate(
                    ['user_detail_id' => $userDetail->id],
                    [
                        'nim' => $this->nim,
                        'fakultas_id' => $this->fakultas_id,
                        'prodi_id' => $this->prodi_id,
                        'semester' => $this->semester,
                        'status' => $this->status_mahasiswa,
                        'sks' => $this->sks,
                    ]
                );
            }

            \Illuminate\Support\Facades\DB::commit();
            
            session()->flash('success', 'Profil berhasil diperbarui');
            return redirect()->route('profil');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            Log::error("Simpan Profil Error: " . $e->getMessage());
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Gagal menyimpan profil: ' . $e->getMessage()]);
        }
    }

    public function syncWithApi()
    {
        $token = session('sains_api_token');
        $synced = app(SainsApiService::class)->syncUserDetail(auth()->user(), $token);

        // dd($synced);

        if ($synced['success']) {
            $this->mount();
            $this->dispatch('alert', ['type' => 'success', 'message' => $synced['message']]);
        } else {
            $this->dispatch('alert', ['type' => 'error', 'message' => $synced['message']]);
        }
    }

    public function render()
    {
        return view('livewire.dashboard.profil.edit.index', [
            'agamas' => Agama::all(),
            'fakultases' => Fakultas::where('aktif', true)->orderBy('nama')->get(),
            'prodis' => $this->fakultas_id ? Prodi::where('fakultas_id', $this->fakultas_id)->orderBy('nama')->get() : collect(),
            'jabatans_struktural' => Jabatan::where('jenis', 'struktural')->orWhereNull('jenis')->orderBy('nama')->get(),
            'jabatans_fungsional' => Jabatan::where('jenis', 'fungsional')->orderBy('nama')->get(),
            'list_unit_kerja' => [
                'Rektorat', 'Fakultas Teknik', 'Fakultas Ilmu Kesehatan', 
                'Fakultas Keguruan dan Ilmu Pendidikan', 'Fakultas Hukum',
                'Lembaga Penelitian', 'Lembaga Pengabdian', 'Biro Administrasi Umum',
                'Biro Akademik', 'UPT Perpustakaan', 'UPT Komputer'
            ],
            'list_divisi' => [
                'Keuangan', 'Kepegawaian', 'Sarana Prasarana', 'Hubungan Masyarakat',
                'Teknologi Informasi', 'Administrasi Akademik', 'Kemahasiswaan'
            ],
            'golongans' => Golongan::all(),
            'status_pegawais' => StatusKepegawaian::all(),
            'banks' => Bank::all(),
        ]);
    }
}
