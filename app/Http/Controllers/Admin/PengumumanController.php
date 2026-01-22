<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class PengumumanController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::orderBy('tanggal_publish', 'desc')->get();
        return view('admin.pengumuman', compact('pengumuman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'nullable|string',
            'isi' => 'required',
            'tanggal_publish' => 'required|date',
            'status' => 'required|in:draft,publish',
            'prioritas' => 'required|in:biasa,penting,urgent',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->judul);

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('lampiran_pengumuman', 'public');
        }

        Pengumuman::create($data);

        return redirect()->route('admin.pengumuman')
            ->with('success', 'Pengumuman berhasil ditambahkan');
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'nullable|string',
            'isi' => 'required',
            'tanggal_publish' => 'required|date',
            'status' => 'required|in:draft,publish',
            'prioritas' => 'required|in:biasa,penting,urgent',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->judul);

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('lampiran_pengumuman', 'public');
        }

        $pengumuman->update($data);

        return redirect()->route('admin.pengumuman')
            ->with('success', 'Pengumuman berhasil diperbarui');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()->back()->with('success', 'Pengumuman Berhasil dihapus');
;
    }
}
