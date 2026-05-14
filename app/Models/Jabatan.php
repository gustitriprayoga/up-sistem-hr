<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Jabatan extends Model
{
    use HasUuids;
    
    protected $table = 'jabatan';
    protected $fillable = ['kode', 'nama', 'jenis', 'level', 'tunjangan', 'deskripsi', 'aktif'];
}
