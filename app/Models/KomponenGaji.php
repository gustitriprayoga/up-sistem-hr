<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class KomponenGaji extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    protected $table = 'komponen_gaji';

    protected $fillable = [
        'kode',
        'nama',
        'jenis',
        'tipe',
        'nilai_default',
        'kena_pajak',
        'kena_bpjs',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'nilai_default' => 'decimal:2',
        'kena_pajak' => 'boolean',
        'kena_bpjs' => 'boolean',
        'aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function konfigurasiPegawai()
    {
        return $this->hasMany(KonfigurasiGajiPegawai::class, 'komponen_gaji_id');
    }
}
