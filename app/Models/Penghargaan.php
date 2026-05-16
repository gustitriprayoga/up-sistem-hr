<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penghargaan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'penghargaan';

    protected $fillable = [
        'user_detail_id',
        'jenis',
        'nama',
        'pemberi',
        'tanggal',
        'file_sk',
        'keterangan',
    ];

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }
}
