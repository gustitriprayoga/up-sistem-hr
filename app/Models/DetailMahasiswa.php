<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class DetailMahasiswa extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'detail_mahasiswa';

    protected $fillable = [
        'user_detail_id',
        'nim',
        'semester',
        'status',
        'fakultas_id',
        'prodi_id',
        'sks',
    ];

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'fakultas_id');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }
}
