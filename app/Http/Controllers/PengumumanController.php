<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function pengumuman(Request $request)
    {
        // Ambil filter dari URL (?filter=...)
        $filter = $request->get('filter', 'semua');

        $pengumuman = Pengumuman::where('status', 'publish')

            // ================= FILTER PRIORITAS =================
            ->when(in_array($filter, ['urgent', 'penting', 'biasa']), function ($q) use ($filter) {
                $q->where('prioritas', $filter);
            })

            // ================= FILTER TERBARU =================
            ->when($filter === 'terbaru', function ($q) {
                $q->orderBy('created_at', 'desc');
            }, function ($q) {
                $q->orderBy('tanggal_publish', 'desc');
            })

            ->get();

        return view('umum.pengumuman', compact('pengumuman', 'filter'));
    }

    public function detail($prioritas, $id)
    {
        $pengumuman = Pengumuman::where('id', $id)
            ->where('prioritas', $prioritas)
            ->where('status', 'publish')
            ->firstOrFail();

        return view('umum.pengumuman-detail', compact('pengumuman'));
    }

}
