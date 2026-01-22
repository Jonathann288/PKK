<?php

namespace App\Http\Controllers\Admin\pokja3;

use App\Http\Controllers\Controller;
use App\Models\anggotapokja3;
use Illuminate\Http\Request;

class Anggota3Controller extends Controller
{
    public function index()
    {
        $anggota = anggotapokja3::orderByRaw("
        CASE jabatan
            WHEN 'Ketua Bidang' THEN 1
            WHEN 'Ketua Pokja III' THEN 2
            WHEN 'Wakil Ketua Pokja III' THEN 3
            WHEN 'Sekretaris' THEN 4
            WHEN 'Anggota' THEN 5
            ELSE 99
        END
    ")->get();

        return view('admin.pokja3.anggota', compact('anggota'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'jabatan' => 'required|string',
            'foto' => 'required|image|max:2048',
        ]);

        try {
            $path = $request->file('foto')->store('anggota_pokja3', 'public');

            // PRIORITAS URUTAN BERDASARKAN JABATAN
            $jabatanUrutan = [
                'Ketua Bidang' => 1,
                'Ketua Pokja III' => 2,
                'Wakil Ketua Pokja III' => 3,
                'Sekretaris' => 4,
                'Anggota' => 5,
            ];

            $urutan = $jabatanUrutan[$request->jabatan] ?? 99;

            anggotapokja3::create([
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'foto' => $path,
                'urutan' => $urutan,
            ]);

            return redirect()
                ->route('admin.pokja3.anggota')
                ->with('swal_success', 'Anggota POKJA III berhasil ditambahkan');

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

        $anggotapokja3 = anggotapokja3::findOrFail($id);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('anggota_pokja3', 'public');
            $anggotapokja3->foto = $path;
        }

        $anggotapokja3->nama = $request->nama;
        $anggotapokja3->jabatan = $request->jabatan;
        $anggotapokja3->save();

        return redirect()
            ->route('admin.pokja3.anggota')
            ->with('swal_success', 'Anggota POKJA III berhasil diperbarui');
    }


    public function destroy($id)
    {
        try {
            $anggotapokja3 = anggotapokja3::findOrFail($id);
            $anggotapokja3->delete();

            return redirect()
                ->route('admin.pokja3.anggota')
                ->with('swal_success', 'Anggota POKJA III berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
