<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PemimpinPKK;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PemimpinPKKController extends Controller
{
    public function index()
    {
        $pemimpin = PemimpinPKK::first();
        return view('admin.pemimpin', compact('pemimpin'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'gelar' => 'nullable|string',
            'jabatan' => 'required|string',
            'periode_awal' => 'required|digits:4',
            'periode_akhir' => 'required|digits:4',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:10000'
        ]);

        // Ambil data lama
        $old = PemimpinPKK::first();

        // Hapus foto lama
        if ($old && $old->foto && Storage::disk('public')->exists($old->foto)) {
            Storage::disk('public')->delete($old->foto);
        }

        // Hapus data lama
        PemimpinPKK::truncate();

        // Upload foto baru
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pemimpin', 'public');
        }

        PemimpinPKK::create([
            'nama' => $request->nama,
            'gelar' => $request->gelar,
            'jabatan' => $request->jabatan,
            'periode_awal' => $request->periode_awal,
            'periode_akhir' => $request->periode_akhir,
            'foto' => $fotoPath
        ]);

        return back()->with('success', 'Data pemimpin berhasil disimpan');
    }
}
