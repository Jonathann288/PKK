<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\pembinaPKK;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilPembinaController extends Controller
{
    public function index()
    {
        $pembina = PembinaPKK::first();
        return view('admin.pembina', compact('pembina'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required',
            'riwayat_pendidikan' => 'nullable|array',
            'karir' => 'nullable|array'
        ]);

        $data = $request->only([
            'nama',
            'tempat_lahir',
            'tanggal_lahir',
            'agama',
            'riwayat_pendidikan',
            'karir'
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pembina', 'public');
        }

        PembinaPKK::create($data);

        return back()->with('swal_success', 'Data pembina berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $pembina = PembinaPKK::findOrFail($id);

        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required',
            'riwayat_pendidikan' => 'nullable|array',
            'karir' => 'nullable|array'
        ]);

        $data = $request->only([
            'nama',
            'tempat_lahir',
            'tanggal_lahir',
            'agama',
            'riwayat_pendidikan',
            'karir'
        ]);

        // jika upload foto baru
        if ($request->hasFile('foto')) {

            // hapus foto lama
            if ($pembina->foto) {
                Storage::disk('public')->delete($pembina->foto);
            }

            $data['foto'] = $request->file('foto')->store('pembina', 'public');
        }

        $pembina->update($data);

        return back()->with('swal_success', 'Data pembina berhasil diperbarui');
    }

    public function destroy()
    {
        $pembina = pembinaPKK::first();

        if (!$pembina) {
            return back()->with('swal_error', 'Data pembina tidak ditemukan');
        }

        // hapus foto jika ada
        if ($pembina->foto) {
            Storage::disk('public')->delete($pembina->foto);
        }

        $pembina->delete();

        return back()->with('swal_success', 'Data pembina berhasil dihapus');
    }

}
