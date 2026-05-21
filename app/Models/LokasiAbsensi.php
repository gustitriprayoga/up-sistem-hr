<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LokasiAbsensi extends Model
{
    use HasUuids;

    protected $fillable = [
        'nama',
        'alamat',
        'latitude',
        'longitude',
        'radius',
        'jam_buka',
        'jam_tutup',
        'berlaku_semua_unit',
        'aktif',
        'urutan',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'radius' => 'integer',
        'berlaku_semua_unit' => 'boolean',
        'aktif' => 'boolean',
        'urutan' => 'integer',
        'jam_buka' => 'datetime:H:i',
        'jam_tutup' => 'datetime:H:i',
    ];

    public function unitKerja()
    {
        return $this->belongsToMany(UnitKerja::class, 'lokasi_absensi_unit_kerja', 'lokasi_absensi_id', 'unit_kerja_id')->withTimestamps();
    }

    /**
     * Scope untuk mendapatkan lokasi aktif saja
     */
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    /**
     * Scope untuk mengurutkan berdasarkan field urutan
     */
    public function scopeTerurut($query)
    {
        return $query->orderBy('urutan')->orderBy('nama');
    }

    /**
     * Hitung jarak dari koordinat tertentu ke lokasi ini (dalam meter)
     * Menggunakan formula Haversine
     */
    public function hitungJarakDari(float $lat, float $lon): float
    {
        $earthRadius = 6371000; // Meter

        $dLat = deg2rad($this->latitude - $lat);
        $dLon = deg2rad($this->longitude - $lon);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat)) * cos(deg2rad($this->latitude)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Cek apakah koordinat tertentu berada dalam radius lokasi ini
     */
    public function dalamRadius(float $lat, float $lon): bool
    {
        return $this->hitungJarakDari($lat, $lon) <= $this->radius;
    }

    /**
     * Get semua lokasi aktif yang dapat digunakan untuk absensi
     */
    public static function getLokasiAktif(): \Illuminate\Database\Eloquent\Collection
    {
        return static::aktif()->terurut()->get();
    }

    /**
     * Cari lokasi terdekat dari koordinat tertentu yang masih dalam radius
     */
    public static function cariLokasiTerdekat(float $lat, float $lon): ?self
    {
        $lokasiAktif = static::getLokasiAktif();

        foreach ($lokasiAktif as $lokasi) {
            if ($lokasi->dalamRadius($lat, $lon)) {
                return $lokasi;
            }
        }

        return null;
    }

    /**
     * Get lokasi terdekat beserta jaraknya (untuk keperluan UI/debugging)
     */
    public static function getLokasiTerdekatDenganJarak(float $lat, float $lon): ?array
    {
        $lokasiAktif = static::getLokasiAktif();
        $terdekat = null;
        $jarakTerdekat = PHP_FLOAT_MAX;

        foreach ($lokasiAktif as $lokasi) {
            $jarak = $lokasi->hitungJarakDari($lat, $lon);
            if ($jarak < $jarakTerdekat) {
                $jarakTerdekat = $jarak;
                $terdekat = $lokasi;
            }
        }

        if (!$terdekat) {
            return null;
        }

        return [
            'lokasi' => $terdekat,
            'jarak' => $jarakTerdekat,
            'dalam_radius' => $jarakTerdekat <= $terdekat->radius,
        ];
    }
}
