<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class UserDetail extends Model
{
    use HasFactory, HasUuids, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $table = "user_details";

    protected $fillable = [
        "nama_lengkap",
        "nama_panggilan",
        "nik",
        "tempat_lahir",
        "tanggal_lahir",
        "jenis_kelamin",
        "agama_id",
        "status_perkawinan",
        "jumlah_tanggungan",
        "no_hp",
        "no_telepon",
        "email",
        "email_kampus",
        "alamat_ktp",
        "unit_kerja_id",
        "provinsi_id",
        "provinsi",
        "kabupaten_id",
        "kabupaten",
        "kecamatan_id",
        "kecamatan",
        "kelurahan_id",
        "kelurahan",
        "alamat_domisili",
        "kode_pos",
        "bank_id",
        "no_rekening",
        "nama_rekening",
        "no_kk",
        "npwp",
        "bpjs_kes",
        "bpjs_tk",
        "file_ktp",
        "file_kk",
        "file_npwp",
        "file_bpjs_kes",
        "file_bpjs_tk",
        "foto",
        "tanda_tangan",
        "aktif",
    ];

    public function user()
    {
        return $this->hasOne(User::class, "user_detail_id");
    }

    public function detailDosen()
    {
        return $this->hasOne(DetailDosen::class, "user_detail_id");
    }

    public function detailPegawai()
    {
        return $this->hasOne(DetailPegawai::class, "user_detail_id");
    }

    public function detailMahasiswa()
    {
        return $this->hasOne(DetailMahasiswa::class, "user_detail_id");
    }

    public function riwayatPendidikan()
    {
        return $this->hasMany(RiwayatPendidikan::class, "user_detail_id");
    }

    public function riwayatJabatan()
    {
        return $this->hasMany(RiwayatJabatan::class, "user_detail_id");
    }

    public function riwayatGolongan()
    {
        return $this->hasMany(RiwayatGolongan::class, "user_detail_id");
    }

    public function keluarga()
    {
        return $this->hasMany(KeluargaUser::class, "user_detail_id");
    }

    public function kontakDarurat()
    {
        return $this->hasMany(KontakDaruratUser::class, "user_detail_id");
    }

    public function sertifikasi()
    {
        return $this->hasMany(RiwayatSertifikasi::class, "user_detail_id");
    }

    public function organisasi()
    {
        return $this->hasMany(RiwayatOrganisasi::class, "user_detail_id");
    }

    public function penghargaan()
    {
        return $this->hasMany(Penghargaan::class, "user_detail_id");
    }

    public function sanksi()
    {
        return $this->hasMany(Sanksi::class, "user_detail_id");
    }

    public function agama()
    {
        return $this->belongsTo(Agama::class, "agama_id");
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, "bank_id");
    }

    public function presensi()
    {
        return $this->hasMany(Presensi::class, "user_detail_id");
    }

    public function jadwalPegawai()
    {
        return $this->hasMany(JadwalPegawai::class, "user_detail_id");
    }

    public function rekapitulasiPresensi()
    {
        return $this->hasMany(RekapitulasiPresensi::class, "user_detail_id");
    }

    public function pegawaiShifts()
    {
        return $this->hasMany(PegawaiShift::class, 'user_detail_id');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function konfigurasiGaji()
    {
        return $this->hasMany(KonfigurasiGajiPegawai::class, 'user_detail_id');
    }
}
