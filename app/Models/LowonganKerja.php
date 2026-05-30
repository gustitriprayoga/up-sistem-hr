<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class LowonganKerja extends Model
{
    use HasUuids, LogsActivity;

    protected $table = 'lowongan_kerja';

    protected $fillable = [
        'judul_posisi',
        'deskripsi_pekerjaan',
        'kualifikasi',
        'tipe',
        'tanggal_tutup',
        'status'
    ];

    protected $casts = [
        'tanggal_tutup' => 'date'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function pelamars()
    {
        return $this->hasMany(Pelamar::class, 'lowongan_id');
    }
}
