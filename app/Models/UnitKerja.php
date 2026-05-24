<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class UnitKerja extends Model
{
    use HasUuids, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $table = 'unit_kerja';

    protected $fillable = [
        'kode',
        'nama',
        'jenis',
        'parent_id',
        'kepala_unit_id',
        'telepon',
        'email',
        'alamat',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    // Relationship: Parent Unit (self-referential)
    public function parent(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'parent_id');
    }

    // Relationship: Children Units (self-referential)
    public function children(): HasMany
    {
        return $this->hasMany(UnitKerja::class, 'parent_id');
    }

    // Relationship: Kepala Unit
    public function kepalaUnit(): BelongsTo
    {
        return $this->belongsTo(UserDetail::class, 'kepala_unit_id');
    }

    // Relationship: Lokasi Absensi
    public function lokasiAbsensi()
    {
        return $this->belongsToMany(LokasiAbsensi::class, 'lokasi_absensi_unit_kerja', 'unit_kerja_id', 'lokasi_absensi_id')->withTimestamps();
    }

    // Scope: Active units only
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    // Scope: Root units (no parent)
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    // Scope: By jenis
    public function scopeByJenis($query, $jenis)
    {
        return $query->where('jenis', $jenis);
    }

    // Helper: Get full hierarchy path
    public function getHierarchyPathAttribute(): string
    {
        $path = [$this->nama];
        $parent = $this->parent;

        while ($parent) {
            array_unshift($path, $parent->nama);
            $parent = $parent->parent;
        }

        return implode(' → ', $path);
    }

    // Helper: Get all descendants (recursive)
    public function getAllDescendants()
    {
        $descendants = collect();

        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getAllDescendants());
        }

        return $descendants;
    }

    // Relationship: User Details
    public function userDetails(): HasMany
    {
        return $this->hasMany(UserDetail::class, 'unit_kerja_id');
    }
}
