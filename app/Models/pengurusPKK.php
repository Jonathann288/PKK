<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pengurusPKK extends Model
{
    protected $table = 'penguruspkk';

    protected $fillable = [
        'bagian',
        'jabatan',
        'nama',
        'urutan',
        'status'
    ];
}
