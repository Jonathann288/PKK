<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class BeritaUmumController extends Controller
{
    public function index(Request $request)
    {
        // ================= BERITA =================
        $beritaumum = Berita::with('kategori')
            ->where('status', 'publish')

            ->when($request->judul, function ($query) use ($request) {
                $query->where('judul', 'like', '%' . $request->judul . '%');
            })

            ->when($request->tanggal, function ($query) use ($request) {
                $query->whereDate('tanggal_publish', $request->tanggal);
            })

            ->orderBy('tanggal_publish', 'desc')
            ->get();

        // ================= PENGUMUMAN =================
        $pengumuman = Pengumuman::where('status', 'publish')
            ->orderBy('tanggal_publish', 'desc')
            ->limit(5)
            ->get();

        return view('umum.berita', compact(
            'beritaumum',
            'pengumuman'
        ));
    }

    public function show($id)
    {
        // ================= BERITA DETAIL =================
        $berita = Berita::with('kategori')
            ->where('status', 'publish')
            ->findOrFail($id);

        // ================= KATEGORI =================
        $kategoriBerita = Kategori::withCount([
            'berita' => function ($q) {
                $q->where('status', 'publish');
            }
        ])->get();

        // ================= BERITA LAINNYA =================
        $beritaLainnya = Berita::with('kategori')
            ->where('status', 'publish')
            ->where('id', '!=', $id)
            ->orderBy('tanggal_publish', 'desc')
            ->limit(5)
            ->get();

        // ================= PENGUMUMAN =================
        $pengumuman = Pengumuman::where('status', 'publish')
            ->orderBy('tanggal_publish', 'desc')
            ->limit(5)
            ->get();

        return view('umum.berita-detail', compact(
            'berita',
            'kategoriBerita',
            'beritaLainnya',
            'pengumuman'
        ));
    }
}
