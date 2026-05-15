<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KeluargaUser extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'keluarga_user';

    protected $fillable = [
        'user_detail_id',
        'nama',
        'nik',
        'hubungan',
        'jenis_kelamin',
        'tanggal_lahir',
        'pekerjaan',
        'tanggungan',
    ];

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }
}
