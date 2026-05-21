<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class PegawaiShift extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    protected $table = 'pegawai_shift';

    protected $fillable = [
        'user_detail_id',
        'shift_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'hari_kerja',
        'aktif',
        'catatan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'hari_kerja' => 'array',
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

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    /**
     * Cek apakah shift berlaku pada tanggal tertentu
     */
    public function isActiveOnDate($date): bool
    {
        if (!$this->aktif) return false;

        $checkDate = is_string($date) ? \Carbon\Carbon::parse($date) : $date;
        
        if ($this->tanggal_mulai && $checkDate->lt($this->tanggal_mulai)) return false;
        if ($this->tanggal_selesai && $checkDate->gt($this->tanggal_selesai)) return false;

        // Cek hari kerja
        if (!empty($this->hari_kerja)) {
            $dayName = strtolower($checkDate->locale('id')->dayName);
            return in_array($dayName, array_map('strtolower', $this->hari_kerja));
        }

        return true;
    }
}
