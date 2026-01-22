<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use App\Models\PesanKontak;
use Illuminate\Http\Request;

class KontakPublicController extends Controller
{
    public function index()
    {
        $kontak = Kontak::first();
        return view('umum.kontak', compact('kontak'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'subjek' => 'required',
            'pesan' => 'required',
        ]);

        PesanKontak::create($request->all());

        return redirect()->back()
            ->with('swal_success', 'Pesan berhasil dikirim');
    }
}
