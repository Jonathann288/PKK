<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tentang;
use Illuminate\Http\Request;

class TentangController extends Controller
{
    public function index()
    {
        $tentang = Tentang::first();
        return view('admin.tentang', compact('tentang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            Tentang::updateOrCreate(
                ['id' => 1],
                ['description' => $request->description]
            );

            return redirect()
                ->route('admin.tentang')
                ->with('swal_success', 'Tentang PKK berhasil disimpan');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menyimpan Tentang PKK')
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            $tentang = Tentang::findOrFail($id);
            $tentang->update([
                'description' => $request->description,
            ]);

            return redirect()
                ->route('admin.tentang')
                ->with('swal_success', 'Tentang PKK berhasil diperbarui');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal memperbarui data')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $tentang = Tentang::findOrFail($id);
            $tentang->delete();

            return redirect()
                ->route('admin.tentang')
                ->with('swal_success', 'Tentang PKK berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
