<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ItemPenggajian extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    protected $table = 'item_penggajian';

    protected $fillable = [
        'detail_penggajian_id',
        'komponen_gaji_id',
        'nama_komponen',
        'jenis',
        'nilai',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function detail()
    {
        return $this->belongsTo(DetailPenggajian::class, 'detail_penggajian_id');
    }

    public function komponen()
    {
        return $this->belongsTo(KomponenGaji::class, 'komponen_gaji_id');
    }

    public function komponenGaji()
    {
        return $this->belongsTo(KomponenGaji::class, 'komponen_gaji_id');
    }
}
