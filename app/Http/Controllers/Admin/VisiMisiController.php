<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\visimisi;
use Illuminate\Http\Request;

class VisiMisiController extends Controller
{
    public function index()
    {
        $visimisi = visimisi::first();
        return view('admin.visimisi', compact('visimisi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            VisiMisi::updateOrCreate(
                ['id' => 1],
                ['description' => $request->description]
            );

            return redirect()
                ->route('admin.visimisi')
                ->with('swal_success', 'Visi & Misi berhasil disimpan');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menyimpan Visi & Misi')
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            $visimisi = VisiMisi::findOrFail($id);
            $visimisi->update([
                'description' => $request->description,
            ]);

            return redirect()
                ->route('admin.visimisi')
                ->with('swal_success', 'Visi & Misi berhasil diperbarui');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal memperbarui data')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $visimisi = VisiMisi::findOrFail($id);
            $visimisi->delete();

            return redirect()
                ->route('admin.visimisi')
                ->with('swal_success', 'Visi & Misi berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
