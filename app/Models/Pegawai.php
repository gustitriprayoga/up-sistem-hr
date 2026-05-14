<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pegawai extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'pegawai';

    protected $fillable = [
        'nip', 'nik', 'nidn', 'npwp', 'bpjs_kes', 'bpjs_tk',
        'nama_lengkap', 'nama_panggilan', 'jenis_kelamin', 'tanggal_lahir', 'tempat_lahir',
        'agama_id', 'status_perkawinan', 'jumlah_tanggungan',
        'alamat_ktp', 'provinsi_id', 'provinsi', 'kabupaten_id', 'kabupaten', 
        'kecamatan_id', 'kecamatan', 'kelurahan_id', 'kelurahan',
        'alamat_domisili', 'kode_pos', 'no_telepon', 'no_hp', 'email', 'email_kampus',
        'jabatan_id', 'fakultas_id', 'prodi_id', 'unit_kerja_non_akademik', 'divisi',
        'golongan_id', 'status_kepegawaian_id', 'tanggal_masuk', 'tanggal_pengangkatan',
        'tanggal_pensiun', 'tanggal_keluar', 'alasan_keluar',
        'bank_id', 'no_rekening', 'nama_rekening',
        'foto', 'tanda_tangan', 'aktif'
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'pegawai_id');
    }

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'fakultas_id');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }
    
    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    public function golongan()
    {
        return $this->belongsTo(Golongan::class, 'golongan_id');
    }

    public function statusKepegawaian()
    {
        return $this->belongsTo(StatusKepegawaian::class, 'status_kepegawaian_id');
    }

    public function riwayatPendidikan()
    {
        return $this->hasMany(RiwayatPendidikan::class, 'pegawai_id');
    }

    public function riwayatJabatan()
    {
        return $this->hasMany(RiwayatJabatan::class, 'pegawai_id');
    }
}
