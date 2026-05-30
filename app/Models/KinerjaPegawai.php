<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class KinerjaPegawai extends Model
{
    use HasUuids, LogsActivity;

    protected $table = 'kinerja_pegawai';

    protected $fillable = [
        'skp_target_id',
        'realisasi_kuantitas',
        'realisasi_kualitas',
        'nilai_capaian',
        'umpan_balik_atasan',
        'predikat',
    ];

    protected $casts = [
        'nilai_capaian' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function skpTarget()
    {
        return $this->belongsTo(SkpTarget::class, 'skp_target_id');
    }
}
