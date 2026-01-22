<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Agenda extends Model
{
    use HasFactory;

    // Nama tabel (opsional, tapi aman)
    protected $table = 'agenda';

    /**
     * Kolom yang boleh diisi (mass assignment)
     */
    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'status',
    ];

    /**
     * Cast tipe data
     */
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];


    /**
     * Scope: hanya agenda yang dipublish
     */
    public function scopePublish($query)
    {
        return $query->where('status', 'publish');
    }

    /**
     * Scope: agenda pada tanggal tertentu
     */
    public function scopeTanggal($query, $tanggal)
    {
        return $query->whereDate('tanggal_mulai', $tanggal);
    }

    /**
     * Helper: cek apakah agenda berlangsung hari ini
     */
    public function isToday()
    {
        return Carbon::parse($this->tanggal_mulai)->isToday();
    }

}
