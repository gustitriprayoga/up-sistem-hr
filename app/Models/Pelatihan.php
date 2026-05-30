<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Pelatihan extends Model
{
    use HasUuids, LogsActivity;

    protected $table = 'pelatihan';

    protected $fillable = [
        'nama_pelatihan',
        'kategori',
        'penyelenggara',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'durasi_jam',
        'kuota',
        'deskripsi',
        'status'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function pesertas()
    {
        return $this->hasMany(PesertaPelatihan::class, 'pelatihan_id');
    }
}
