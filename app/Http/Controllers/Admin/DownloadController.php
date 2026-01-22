<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::latest()->get();
        return view('admin.download', compact('downloads'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'file' => 'required|mimes:pdf|max:5120',
        ]);

        $filePath = $request->file('file')->store('downloads', 'public');

        Download::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file' => $filePath,
        ]);

        return redirect()->route('admin.download')
            ->with('swal_success', 'Dokumen berhasil ditambahkan');
    }


    public function update(Request $request, $id)
    {
        $download = Download::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'file' => 'nullable|mimes:pdf|max:5120',
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($download->file);
            $download->file = $request->file('file')->store('downloads', 'public');
        }

        $download->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file' => $download->file,
        ]);

        return redirect()->route('admin.download')
            ->with('swal_success', 'Dokumen berhasil diperbarui');
    }


    public function destroy($id)
    {
        $download = Download::findOrFail($id);
        Storage::disk('public')->delete($download->file);
        $download->delete();

        return redirect()->route('admin.download')
            ->with('swal_success', 'Dokumen berhasil dihapus');
    }

}
