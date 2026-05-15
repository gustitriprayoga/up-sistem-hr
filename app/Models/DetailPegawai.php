<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class DetailPegawai extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'detail_pegawai';

    protected $fillable = [
        'user_detail_id',
        'nip',
        'jabatan_struktural',
        'jabatan_fungsional',
        'divisi',
        'unit_kerja',
    ];

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }
}
