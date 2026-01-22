<?php

namespace App\Http\Controllers;

use App\Models\anggotapokja2;
use App\Models\kontenpokja2;
use Illuminate\Http\Request;

class pokja2Controller extends Controller
{
    public function index()
    {
        // Ambil konten POKJA II
        $kontenpokja2 = kontenpokja2::first();

        // Ambil semua anggota POKJA II sesuai urutan jabatan
        $anggota = anggotapokja2::orderByRaw(
            "FIELD(jabatan, 'Ketua Bidang','Ketua Pokja II','Wakil Ketua Pokja II','Sekretaris','Anggota')"
        )->get();

        // Kirim ke view
        return view('umum.pokja2', compact('kontenpokja2', 'anggota'));
    }
}
