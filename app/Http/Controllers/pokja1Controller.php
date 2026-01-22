<?php

namespace App\Http\Controllers;

use App\Models\kontenpokja1;
use App\Models\AnggotaPokja1;
use Illuminate\Http\Request;

class pokja1Controller extends Controller
{
    public function index()
    {
        // Ambil konten POKJA I
        $kontenpokja1 = kontenpokja1::first();

        // Ambil semua anggota POKJA I sesuai urutan jabatan
        $anggota = AnggotaPokja1::orderByRaw(
            "FIELD(jabatan, 'Ketua Bidang','Ketua Pokja I','Wakil Ketua Pokja I','Sekretaris','Anggota')"
        )->get();

        // Kirim ke view
        return view('umum.pokjaI', compact('kontenpokja1', 'anggota'));
    }
}
