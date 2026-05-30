<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class BebanMengajar extends Model
{
    use HasUuids, LogsActivity;

    protected $table = 'beban_mengajar';

    protected $fillable = [
        'user_detail_id',
        'kode_matkul',
        'nama_matkul',
        'sks',
        'semester',
        'honor_per_sks',
        'total_honor',
        'is_paid'
    ];

    protected $casts = [
        'honor_per_sks' => 'decimal:2',
        'total_honor' => 'decimal:2',
        'is_paid' => 'boolean'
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
}
