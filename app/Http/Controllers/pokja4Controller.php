<?php

namespace App\Http\Controllers;

use App\Models\anggotapokja4;
use App\Models\kontenpokja4;
use Illuminate\Http\Request;

class pokja4Controller extends Controller
{
    public function index()
    {
        // Ambil konten POKJA II
        $kontenpokja4 = kontenpokja4::first();

        // Ambil semua anggota POKJA II sesuai urutan jabatan
        $anggota = anggotapokja4::orderByRaw(
            "FIELD(jabatan, 'Ketua Bidang','Ketua Pokja II','Wakil Ketua Pokja II','Sekretaris','Anggota')"
        )->get();

        // Kirim ke view
        return view('umum.pokja4', compact('kontenpokja4', 'anggota'));
    }
}
