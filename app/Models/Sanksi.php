<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sanksi extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'sanksi';

    protected $fillable = [
        'user_detail_id',
        'jenis',
        'alasan',
        'no_sk',
        'tanggal_sk',
        'tanggal_mulai',
        'tanggal_selesai',
        'file_sk',
    ];

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }
}
