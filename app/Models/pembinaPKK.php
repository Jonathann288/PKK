<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pembinaPKK extends Model
{
    protected $table = 'profilpembina';

    protected $fillable = [
        'foto',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'riwayat_pendidikan',
        'karir'
    ];

    protected $casts = [
        'riwayat_pendidikan' => 'array',
        'karir' => 'array',
        'tanggal_lahir' => 'date'
    ];
}
