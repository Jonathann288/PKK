<?php

namespace App\Http\Controllers\Admin\pokja4;

use App\Http\Controllers\Controller;
use App\Models\kontenpokja4;
use Illuminate\Http\Request;

class Konten4Controller extends Controller
{
    public function index()
    {
        $kontenpokja4 = kontenpokja4::first();
        return view('admin.pokja4.konten', compact('kontenpokja4'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            kontenpokja4::updateOrCreate(
                ['id' => 1],
                ['description' => $request->description]
            );

            return redirect()
                ->route('admin.pokja4.konten')
                ->with('swal_success', 'Konten POKJA IV berhasil disimpan');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menyimpan Konten POKJA IV')
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        try {
            $kontenpokja4 = kontenpokja4::findOrFail($id);
            $kontenpokja4->update([
                'description' => $request->description,
            ]);

            return redirect()
                ->route('admin.pokja4.konten')
                ->with('swal_success', 'Konten POKJA IV berhasil diperbarui');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal memperbarui data')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $kontenpokja4 = kontenpokja4::findOrFail($id);
            $kontenpokja4->delete();

            return redirect()
                ->route('admin.pokja4.konten')
                ->with('swal_success', 'Konten POKJA IV berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
