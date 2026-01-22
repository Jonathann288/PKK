<?php

namespace App\Http\Controllers\Admin\pokja3;

use App\Http\Controllers\Controller;
use App\Models\kontenpokja3;
use Illuminate\Http\Request;

class Konten3Controller extends Controller
{
    public function index()
    {
        $kontenpokja3 = kontenpokja3::first();
        return view('admin.pokja3.konten', compact('kontenpokja3'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            kontenpokja3::updateOrCreate(
                ['id' => 1],
                ['description' => $request->description]
            );

            return redirect()
                ->route('admin.pokja3.konten')
                ->with('swal_success', 'Konten POKJA III berhasil disimpan');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menyimpan Konten POKJA III')
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            $kontenpokja3 = kontenpokja3::findOrFail($id);
            $kontenpokja3->update([
                'description' => $request->description,
            ]);

            return redirect()
                ->route('admin.pokja3.konten')
                ->with('swal_success', 'Konten POKJA III berhasil diperbarui');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal memperbarui data')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $kontenpokja3 = kontenpokja3::findOrFail($id);
            $kontenpokja3->delete();

            return redirect()
                ->route('admin.pokja3.konten')
                ->with('swal_success', 'Konten POKJA III berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
