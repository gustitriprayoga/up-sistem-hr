<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Shift extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    protected $table = 'shifts';

    protected $fillable = [
        'nama',
        'kode',
        'jam_masuk',
        'jam_keluar',
        'toleransi_terlambat',
        'lintas_hari',
        'warna',
        'deskripsi',
        'aktif',
    ];

    protected $casts = [
        'lintas_hari' => 'boolean',
        'aktif' => 'boolean',
        'toleransi_terlambat' => 'integer',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function pegawaiShifts()
    {
        return $this->hasMany(PegawaiShift::class, 'shift_id');
    }

    public function userDetails()
    {
        return $this->belongsToMany(UserDetail::class, 'pegawai_shift', 'shift_id', 'user_detail_id')
            ->withPivot('tanggal_mulai', 'tanggal_selesai', 'hari_kerja', 'aktif', 'catatan')
            ->withTimestamps();
    }

    /**
     * Hitung durasi kerja dalam menit
     */
    public function getDurasiMenitAttribute(): int
    {
        $masuk = strtotime($this->jam_masuk);
        $keluar = strtotime($this->jam_keluar);
        
        if ($this->lintas_hari || $keluar < $masuk) {
            $keluar += 86400; // tambah 24 jam
        }
        
        return ($keluar - $masuk) / 60;
    }

    public function getJamKerjaFormatAttribute(): string
    {
        return substr($this->jam_masuk, 0, 5) . ' - ' . substr($this->jam_keluar, 0, 5);
    }
}
