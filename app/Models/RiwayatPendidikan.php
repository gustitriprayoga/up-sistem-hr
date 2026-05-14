<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class RiwayatPendidikan extends Model
{
    use HasUuids;
    
    protected $table = 'riwayat_pendidikan';
    protected $fillable = [
        'pegawai_id', 'pendidikan_id', 'nama_institusi', 'jurusan', 
        'gelar', 'tahun_masuk', 'tahun_lulus', 'ipk', 
        'pendidikan_terakhir', 'ijazah_file'
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function tingkatPendidikan()
    {
        return $this->belongsTo(Pendidikan::class, 'pendidikan_id');
    }
}
