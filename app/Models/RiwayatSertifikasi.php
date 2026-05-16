<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiwayatSertifikasi extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'riwayat_sertifikasi';

    protected $fillable = [
        'user_detail_id',
        'nama_sertifikasi',
        'penerbit',
        'tanggal_terbit',
        'tanggal_kadaluarsa',
        'no_sertifikat',
        'file_sertifikat',
    ];

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }
}
