<?php

namespace App\Http\Controllers\Admin\pokja1;

use App\Http\Controllers\Controller;
use App\Models\anggotapokja1;
use Illuminate\Http\Request;

class Anggota1Controller extends Controller
{
    public function index()
    {
        $anggota = anggotapokja1::orderByRaw("
        CASE jabatan
            WHEN 'Ketua Bidang' THEN 1
            WHEN 'Ketua Pokja I' THEN 2
            WHEN 'Wakil Ketua Pokja I' THEN 3
            WHEN 'Sekretaris' THEN 4
            WHEN 'Anggota' THEN 5
            ELSE 99
        END
    ")->get();

        return view('admin.pokja1.anggota', compact('anggota'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'jabatan' => 'required|string',
            'foto' => 'required|image|max:2048',
        ]);

        try {
            $path = $request->file('foto')->store('anggota_pokja1', 'public');

            // PRIORITAS URUTAN BERDASARKAN JABATAN
            $jabatanUrutan = [
                'Ketua Bidang' => 1,
                'Ketua Pokja I' => 2,
                'Wakil Ketua Pokja I' => 3,
                'Sekretaris' => 4,
                'Anggota' => 5,
            ];

            $urutan = $jabatanUrutan[$request->jabatan] ?? 99;

            anggotapokja1::create([
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'foto' => $path,
                'urutan' => $urutan,
            ]);

            return redirect()
                ->route('admin.pokja1.anggota')
                ->with('swal_success', 'Anggota POKJA I berhasil ditambahkan');

        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menambahkan anggota')
                ->withInput();
        }
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string',
            'jabatan' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $anggotapokja1 = anggotapokja1::findOrFail($id);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('anggota_pokja1', 'public');
            $anggotapokja1->foto = $path;
        }

        $anggotapokja1->nama = $request->nama;
        $anggotapokja1->jabatan = $request->jabatan;
        $anggotapokja1->save();

        return redirect()
            ->route('admin.pokja1.anggota')
            ->with('swal_success', 'Anggota POKJA 1 berhasil diperbarui');
    }


    public function destroy($id)
    {
        try {
            $anggotapokja1 = anggotapokja1::findOrFail($id);
            $anggotapokja1->delete();

            return redirect()
                ->route('admin.pokja1.anggota')
                ->with('swal_success', 'Anggota POKJA 1 berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
