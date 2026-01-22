<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poksus;
use Illuminate\Http\Request;

class PoksusController extends Controller
{
    public function index()
    {
        $poksus = Poksus::first();
        return view('admin.poksus', compact('poksus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'nullable|string',
        ]);

        try {
            Poksus::updateOrCreate(
                ['id' => 1],
                ['description' => $request->description]
            );

            return redirect()
                ->route('admin.poksus')
                ->with('swal_success', 'Poksus PKK berhasil disimpan');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menyimpan Poksus PKK')
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'nullable|string',
        ]);

        try {
            $poksus = Poksus::findOrFail($id);
            $poksus->update([
                'description' => $request->description,
            ]);

            return redirect()
                ->route('admin.poksus')
                ->with('swal_success', 'Poksus PKK berhasil diperbarui');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal memperbarui data')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $poksus = Poksus::findOrFail($id);
            $poksus->delete();

            return redirect()
                ->route('admin.poksus')
                ->with('swal_success', 'Poksus PKK berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }

}
