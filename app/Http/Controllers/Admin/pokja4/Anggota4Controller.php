<?php

namespace App\Http\Controllers\Admin\pokja4;

use App\Http\Controllers\Controller;
use App\Models\anggotapokja4;
use Illuminate\Http\Request;

class Anggota4Controller extends Controller
{
    public function index()
    {
        $anggota = anggotapokja4::orderByRaw("
        CASE jabatan
            WHEN 'Ketua Bidang' THEN 1
            WHEN 'Ketua Pokja III' THEN 2
            WHEN 'Wakil Ketua Pokja III' THEN 3
            WHEN 'Sekretaris' THEN 4
            WHEN 'Anggota' THEN 5
            ELSE 99
        END
    ")->get();

        return view('admin.pokja4.anggota', compact('anggota'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'jabatan' => 'required|string',
            'foto' => 'required|image|max:2048',
        ]);

        try {
            $path = $request->file('foto')->store('anggota_pokja4', 'public');

            // PRIORITAS URUTAN BERDASARKAN JABATAN
            $jabatanUrutan = [
                'Ketua Bidang' => 1,
                'Ketua Pokja IV' => 2,
                'Wakil Ketua Pokja IV' => 3,
                'Sekretaris' => 4,
                'Anggota' => 5,
            ];

            $urutan = $jabatanUrutan[$request->jabatan] ?? 99;

            anggotapokja4::create([
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'foto' => $path,
                'urutan' => $urutan,
            ]);

            return redirect()
                ->route('admin.pokja4.anggota')
                ->with('swal_success', 'Anggota POKJA IV berhasil ditambahkan');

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

        $anggotapokja4 = anggotapokja4::findOrFail($id);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('anggota_pokja4', 'public');
            $anggotapokja4->foto = $path;
        }

        $anggotapokja4->nama = $request->nama;
        $anggotapokja4->jabatan = $request->jabatan;
        $anggotapokja4->save();

        return redirect()
            ->route('admin.pokja4.anggota')
            ->with('swal_success', 'Anggota POKJA IV berhasil diperbarui');
    }


    public function destroy($id)
    {
        try {
            $anggotapokja4 = anggotapokja4::findOrFail($id);
            $anggotapokja4->delete();

            return redirect()
                ->route('admin.pokja4.anggota')
                ->with('swal_success', 'Anggota POKJA IV berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
