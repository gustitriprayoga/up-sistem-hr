<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class SkpTarget extends Model
{
    use HasUuids, LogsActivity;

    protected $table = 'skp_targets';

    protected $fillable = [
        'user_detail_id',
        'judul_target',
        'deskripsi',
        'tahun',
        'semester',
        'target_kuantitas',
        'satuan_kuantitas',
        'target_kualitas',
        'status',
        'approved_by',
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

    public function kinerja()
    {
        return $this->hasOne(KinerjaPegawai::class, 'skp_target_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
