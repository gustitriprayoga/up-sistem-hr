<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class RiwayatPendidikan extends Model
{
    use HasUuids;
    
    protected $table = 'riwayat_pendidikan';
    protected $fillable = [
        'user_detail_id', 'pendidikan_id', 'nama_institusi', 'jurusan',
        'gelar', 'tahun_masuk', 'tahun_lulus', 'ipk',
        'pendidikan_terakhir', 'ijazah_file'
    ];

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }
    public function tingkatPendidikan()
    {
        return $this->belongsTo(Pendidikan::class, 'pendidikan_id');
    }
}
