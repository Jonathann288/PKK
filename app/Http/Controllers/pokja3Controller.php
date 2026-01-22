<?php

namespace App\Http\Controllers;

use App\Models\anggotapokja3;
use App\Models\kontenpokja3;
use Illuminate\Http\Request;

class pokja3Controller extends Controller
{
    public function index()
    {
        // Ambil konten POKJA II
        $kontenpokja3 = kontenpokja3::first();

        // Ambil semua anggota POKJA II sesuai urutan jabatan
        $anggota = anggotapokja3::orderByRaw(
            "FIELD(jabatan, 'Ketua Bidang','Ketua Pokja II','Wakil Ketua Pokja II','Sekretaris','Anggota')"
        )->get();

        // Kirim ke view
        return view('umum.pokja3', compact('kontenpokja3', 'anggota'));
    }
}
