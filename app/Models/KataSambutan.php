<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KataSambutan extends Model
{
    protected $table = 'katasambutan';
    protected $fillable = [
        'nama',
        'gelar',
        'foto',
        'isi',
    ];
}
