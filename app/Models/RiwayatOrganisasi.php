<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiwayatOrganisasi extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'riwayat_organisasi';

    protected $fillable = [
        'user_detail_id',
        'nama_organisasi',
        'jabatan',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
    ];

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }
}
