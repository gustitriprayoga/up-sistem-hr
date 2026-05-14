<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Fakultas extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'fakultas';
    protected $fillable = ['kode', 'nama', 'aktif'];

    public function prodis()
    {
        return $this->hasMany(Prodi::class, 'fakultas_id');
    }
}
