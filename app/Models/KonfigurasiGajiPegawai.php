<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class KonfigurasiGajiPegawai extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    protected $table = 'konfigurasi_gaji_pegawai';

    protected $fillable = [
        'user_detail_id',
        'komponen_gaji_id',
        'nilai',
        'berlaku_mulai',
        'berlaku_sampai',
        'aktif',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
        'berlaku_mulai' => 'date',
        'berlaku_sampai' => 'date',
        'aktif' => 'boolean',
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
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }

    public function komponenGaji()
    {
        return $this->belongsTo(KomponenGaji::class, 'komponen_gaji_id');
    }
}
