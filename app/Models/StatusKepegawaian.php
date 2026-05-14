<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class StatusKepegawaian extends Model
{
    use HasUuids;
    
    protected $table = 'status_kepegawaian';
    protected $fillable = ['kode', 'nama', 'deskripsi'];
}
