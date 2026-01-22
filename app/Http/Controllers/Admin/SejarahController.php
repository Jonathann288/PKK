<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\sejarah;
use Illuminate\Http\Request;

class SejarahController extends Controller
{
    public function index()
    {
        $sejarah = sejarah::first();
        return view('admin.sejarah', compact('sejarah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'nullable|string',
        ]);

        try {
            sejarah::updateOrCreate(
                ['id' => 1],
                ['description' => $request->description]
            );

            return redirect()
                ->route('admin.sejarah')
                ->with('swal_success', 'Sejarah PKK berhasil disimpan');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menyimpan Sejarah PKK')
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'nullable|string',
        ]);

        try {
            $sejarah = sejarah::findOrFail($id);
            $sejarah->update([
                'description' => $request->description,
            ]);

            return redirect()
                ->route('admin.sejarah')
                ->with('swal_success', 'Sejarah PKK berhasil diperbarui');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal memperbarui data')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $sejarah = sejarah::findOrFail($id);
            $sejarah->delete();

            return redirect()
                ->route('admin.sejarah')
                ->with('swal_success', 'Sejarah PKK berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}