<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Golongan extends Model
{
    use HasUuids;
    
    protected $table = 'golongan';
    protected $fillable = ['kode', 'nama', 'pangkat', 'gaji_pokok_min', 'gaji_pokok_max'];
}
