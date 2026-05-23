<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Penggajian extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    protected $table = 'penggajian';

    protected $fillable = [
        'bulan',
        'tahun',
        'status',
        'tanggal_bayar',
        'dibuat_oleh',
        'disetujui_oleh',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function details()
    {
        return $this->hasMany(DetailPenggajian::class, 'penggajian_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }
}
