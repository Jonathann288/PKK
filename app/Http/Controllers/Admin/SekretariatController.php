<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\sekretariat;
use Illuminate\Http\Request;

class SekretariatController extends Controller
{
    public function index()
    {
        $Sekretariat = sekretariat::first();
        return view('admin.sekretariat', compact('Sekretariat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'nullable|string',
        ]);

        try {
            sekretariat::updateOrCreate(
                ['id' => 1],
                ['description' => $request->description]
            );

            return redirect()
                ->route('admin.sekretariat')
                ->with('swal_success', 'Sekretariat PKK berhasil disimpan');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menyimpan Sekretariat PKK')
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'nullable|string',
        ]);

        try {
            $Sekretariat = sekretariat::findOrFail($id);
            $Sekretariat->update([
                'description' => $request->description,
            ]);

            return redirect()
                ->route('admin.sekretariat')
                ->with('swal_success', 'Sekretariat PKK berhasil diperbarui');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal memperbarui data')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $Sekretariat = sekretariat::findOrFail($id);
            $Sekretariat->delete();

            return redirect()
                ->route('admin.sekretariat')
                ->with('swal_success', 'Sekretariat PKK berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('swal_error', 'Gagal menghapus data');
        }
    }
}
