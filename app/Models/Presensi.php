<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Presensi extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    protected $table = "presensi";

    protected $fillable = [
        "user_detail_id",
        "tanggal",
        "jam_masuk",
        "jam_keluar",
        "latitude_masuk",
        "longitude_masuk",
        "latitude_keluar",
        "longitude_keluar",
        "foto_masuk",
        "foto_keluar",
        "metode",
        "terlambat",
        "pulang_awal",
        "status",
        "keterangan",
        "diverifikasi",
        "diverifikasi_oleh",
        "lokasi_id", // Multi-location support
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, "user_detail_id");
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, "diverifikasi_oleh");
    }

    /**
     * Relasi ke lokasi absensi (multi-location support)
     */
    public function lokasi()
    {
        return $this->belongsTo(LokasiAbsensi::class, "lokasi_id");
    }
}