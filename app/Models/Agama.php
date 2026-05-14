<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Agama extends Model
{
    use HasUuids;
    
    protected $table = 'agama';
    protected $fillable = ['nama'];
}
