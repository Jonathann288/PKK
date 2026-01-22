<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pemimpinPKK extends Model
{
    protected $table = 'pemimpinpkk';

    protected $fillable = [
        'nama',
        'gelar',
        'jabatan',
        'periode_awal',
        'periode_akhir',
        'foto'
    ];
}
