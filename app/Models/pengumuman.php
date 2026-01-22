<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumuman';

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'isi',
        'tanggal_publish',
        'status',
        'prioritas',
        'lampiran',
    ];

    protected $casts = [
        'tanggal_publish' => 'date',
    ];
}
