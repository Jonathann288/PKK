<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\atributMars;
use Illuminate\Http\Request;

class AtributMarsController extends Controller
{
    public function index()
    {
        $atributMars = atributMars::first();
        return view('admin.atributMars', compact('atributMars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            atributMars::updateOrCreate(
                ['id' => 1],
                ['description' => $request->description]
            );

            return redirect()
                ->route('admin.atributMars')
                ->with('swal_success', 'Atribut Mars berhasil disimpan');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menyimpan Atribut Mars')
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            $atributMars = atributMars::findOrFail($id);
            $atributMars->update([
                'description' => $request->description,
            ]);

            return redirect()
                ->route('admin.atributMars')
                ->with('swal_success', 'Atribut Mars berhasil diperbarui');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal memperbarui data')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $atributMars = atributMars::findOrFail($id);
            $atributMars->delete();

            return redirect()
                ->route('admin.atributMars')
                ->with('swal_success', 'Atribut Mars berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
