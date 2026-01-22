<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->back()->with('swal_success', 'Kategori berhasil ditambahkan');
    }

    /**
     * UPDATE KATEGORI
     */
    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori,' . $kategori->id,
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->back()->with('swal_success', 'Kategori berhasil diperbarui');
    }

    /**
     * HAPUS KATEGORI
     */
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        // Cegah hapus jika dipakai berita
        if ($kategori->berita()->count() > 0) {
            return redirect()->back()
                ->with('swal_error', 'Kategori tidak bisa dihapus karena masih digunakan berita');
        }

        $kategori->delete();

        return redirect()->back()->with('swal_success', 'Kategori berhasil dihapus');
    }
}
