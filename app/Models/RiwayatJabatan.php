<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class RiwayatJabatan extends Model
{
    use HasUuids;
    
    protected $table = 'riwayat_jabatan';
    protected $fillable = [
        'user_detail_id', 'jabatan_id', 'fakultas_id', 'prodi_id',
        'unit_kerja_non_akademik', 'tanggal_mulai', 'tanggal_selesai',
        'no_sk', 'tanggal_sk', 'file_sk', 'keterangan'
    ];

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }
}
