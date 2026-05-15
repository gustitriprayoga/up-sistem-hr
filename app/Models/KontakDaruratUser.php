<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KontakDaruratUser extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'kontak_darurat_user';

    protected $fillable = [
        'user_detail_id',
        'nama',
        'hubungan',
        'no_hp',
        'alamat',
    ];

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }
}
