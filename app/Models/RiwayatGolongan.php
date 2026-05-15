<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiwayatGolongan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'riwayat_golongan';

    protected $fillable = [
        'user_detail_id',
        'golongan_id',
        'jenis_kenaikan',
        'tanggal_mulai',
        'tanggal_selesai',
        'no_sk',
        'tanggal_sk',
        'file_sk',
    ];

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }

    public function golongan()
    {
        return $this->belongsTo(Golongan::class, 'golongan_id');
    }
}
