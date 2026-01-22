<?php

namespace App\Http\Controllers\Admin\pokja1;

use App\Http\Controllers\Controller;
use App\Models\kontenpokja1;
use Illuminate\Http\Request;

class Konten1Controller extends Controller
{
    public function index()
    {
        $kontenpokja1 = kontenpokja1::first();
        return view('admin.pokja1.konten', compact('kontenpokja1'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            kontenpokja1::updateOrCreate(
                ['id' => 1],
                ['description' => $request->description]
            );

            return redirect()
                ->route('admin.pokja1.konten')
                ->with('swal_success', 'Konten POKJA 1 berhasil disimpan');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menyimpan Konten POKJA 1')
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            $kontenpokja1 = kontenpokja1::findOrFail($id);
            $kontenpokja1->update([
                'description' => $request->description,
            ]);

            return redirect()
                ->route('admin.pokja1.konten')
                ->with('swal_success', 'Konten POKJA 1 berhasil diperbarui');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal memperbarui data')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $kontenpokja1 = kontenpokja1::findOrFail($id);
            $kontenpokja1->delete();

            return redirect()
                ->route('admin.pokja1.konten')
                ->with('swal_success', 'Konten POKJA 1 berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
