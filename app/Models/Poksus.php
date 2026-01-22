<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poksus extends Model
{
    protected $table = 'poksus';

    protected $fillable = [
        'description',
    ];
}
