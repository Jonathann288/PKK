<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use App\Models\PesanKontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::first(); // 1 data saja
        $pesan = PesanKontak::latest()->get();

        return view('admin.kontak', compact('kontak', 'pesan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_telepon' => 'required',
            'alamat' => 'required',
            'jam_operasional' => 'required',
        ]);

        Kontak::updateOrCreate(
            ['id' => 1],
            $request->only('no_telepon', 'alamat', 'jam_operasional')
        );

        return redirect()->back()
            ->with('swal_success', 'Data kontak berhasil disimpan');
    }

    public function destroy($id)
    {
        PesanKontak::findOrFail($id)->delete();

        return redirect()->back()
            ->with('swal_success', 'Pesan berhasil dihapus');
    }
}
