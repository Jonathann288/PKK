<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KataSambutan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class kataSambutanController extends Controller
{
    public function index()
    {
        $sambutan = KataSambutan::first();
        return view('admin.kataSambutan', compact('sambutan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'gelar' => 'required|string|max:255', // WAJIB
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048', // WAJIB
            'isi' => 'required|string',
        ]);


        $data = $request->only(['nama', 'gelar', 'isi']);


        // upload foto (wajib)
        $data['foto'] = $request->file('foto')->store('sambutan', 'public');


        KataSambutan::create($data);


        return redirect()
            ->route('admin.sambutan')
            ->with('swal_success', 'Kata sambutan berhasil disimpan');
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'gelar' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // TIDAK WAJIB
            'isi' => 'required|string',
        ]);

        $sambutan = KataSambutan::first();

        $data = $request->only(['nama', 'gelar', 'isi']);

        // ✅ HANYA JIKA UPLOAD BARU
        if ($request->hasFile('foto')) {

            // hapus foto lama
            if ($sambutan && $sambutan->foto) {
                Storage::disk('public')->delete($sambutan->foto);
            }

            // simpan foto baru
            $data['foto'] = $request->file('foto')->store('sambutan', 'public');
        }

        $sambutan->update($data);

        return redirect()
            ->route('admin.sambutan')
            ->with('swal_success', 'Kata sambutan berhasil diperbarui');
    }
}
