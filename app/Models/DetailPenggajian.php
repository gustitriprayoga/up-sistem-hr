<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class DetailPenggajian extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    protected $table = 'detail_penggajian';

    protected $fillable = [
        'penggajian_id',
        'user_detail_id',
        'gaji_pokok',
        'total_pendapatan',
        'total_potongan',
        'gaji_bersih',
        'pajak_pph21',
        'potongan_bpjs_kes',
        'potongan_bpjs_tk',
        'sudah_ditransfer',
        'no_rekening_tujuan',
        'bank_tujuan',
        'pdf_path',
    ];

    protected $casts = [
        'gaji_pokok' => 'decimal:2',
        'total_pendapatan' => 'decimal:2',
        'total_potongan' => 'decimal:2',
        'gaji_bersih' => 'decimal:2',
        'pajak_pph21' => 'decimal:2',
        'potongan_bpjs_kes' => 'decimal:2',
        'potongan_bpjs_tk' => 'decimal:2',
        'sudah_ditransfer' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function penggajian()
    {
        return $this->belongsTo(Penggajian::class, 'penggajian_id');
    }

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }

    public function items()
    {
        return $this->hasMany(ItemPenggajian::class, 'detail_penggajian_id');
    }
}
