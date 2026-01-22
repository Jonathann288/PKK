<?php

namespace App\Http\Controllers\Admin\pokja2;

use App\Http\Controllers\Controller;
use App\Models\anggotapokja2;
use Illuminate\Http\Request;

class Anggota2Controller extends Controller
{
    public function index()
    {
        $anggota = anggotapokja2::orderByRaw("
        CASE jabatan
            WHEN 'Ketua Bidang' THEN 1
            WHEN 'Ketua Pokja II' THEN 2
            WHEN 'Wakil Ketua Pokja II' THEN 3
            WHEN 'Sekretaris' THEN 4
            WHEN 'Anggota' THEN 5
            ELSE 99
        END
    ")->get();

        return view('admin.pokja2.anggota', compact('anggota'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'jabatan' => 'required|string',
            'foto' => 'required|image|max:2048',
        ]);

        try {
            $path = $request->file('foto')->store('anggota_pokja2', 'public');

            // PRIORITAS URUTAN BERDASARKAN JABATAN
            $jabatanUrutan = [
                'Ketua Bidang' => 1,
                'Ketua Pokja II' => 2,
                'Wakil Ketua Pokja II' => 3,
                'Sekretaris' => 4,
                'Anggota' => 5,
            ];

            $urutan = $jabatanUrutan[$request->jabatan] ?? 99;

            anggotapokja2::create([
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'foto' => $path,
                'urutan' => $urutan,
            ]);

            return redirect()
                ->route('admin.pokja2.anggota')
                ->with('swal_success', 'Anggota POKJA II berhasil ditambahkan');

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

        $anggotapokja2 = anggotapokja2::findOrFail($id);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('anggota_pokja2', 'public');
            $anggotapokja2->foto = $path;
        }

        $anggotapokja2->nama = $request->nama;
        $anggotapokja2->jabatan = $request->jabatan;
        $anggotapokja2->save();

        return redirect()
            ->route('admin.pokja2.anggota')
            ->with('swal_success', 'Anggota POKJA II berhasil diperbarui');
    }


    public function destroy($id)
    {
        try {
            $anggotapokja2 = anggotapokja2::findOrFail($id);
            $anggotapokja2->delete();

            return redirect()
                ->route('admin.pokja2.anggota')
                ->with('swal_success', 'Anggota POKJA II berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
