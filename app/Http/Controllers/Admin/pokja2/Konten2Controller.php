<?php

namespace App\Http\Controllers\Admin\pokja2;

use App\Http\Controllers\Controller;
use App\Models\kontenpokja2;
use Illuminate\Http\Request;

class Konten2Controller extends Controller
{
    public function index()
    {
        $kontenpokja2 = kontenpokja2::first();
        return view('admin.pokja2.konten', compact('kontenpokja2'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            kontenpokja2::updateOrCreate(
                ['id' => 1],
                ['description' => $request->description]
            );

            return redirect()
                ->route('admin.pokja2.konten')
                ->with('swal_success', 'Konten POKJA II berhasil disimpan');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menyimpan Konten POKJA II')
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            $kontenpokja2 = kontenpokja2::findOrFail($id);
            $kontenpokja2->update([
                'description' => $request->description,
            ]);

            return redirect()
                ->route('admin.pokja2.konten')
                ->with('swal_success', 'Konten POKJA II berhasil diperbarui');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal memperbarui data')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $kontenpokja2 = kontenpokja2::findOrFail($id);
            $kontenpokja2->delete();

            return redirect()
                ->route('admin.pokja2.konten')
                ->with('swal_success', 'Konten POKJA II berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
