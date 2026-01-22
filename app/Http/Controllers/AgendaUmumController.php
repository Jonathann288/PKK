<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AgendaUmumController extends Controller
{
    public function index(Request $request)
    {
        // ================= PARAMETER BULAN & TAHUN =================
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        // ================= WAKTU BULAN INI =================
        $startOfMonth = Carbon::create($tahun, $bulan, 1);
        $daysInMonth = $startOfMonth->daysInMonth;
        $startDay = $startOfMonth->dayOfWeek; // 0 = Minggu

        // ================= AGENDA PUBLISH SAJA =================
        $agenda = Agenda::where('status', 'publish')
            ->whereMonth('tanggal_mulai', $bulan)
            ->whereYear('tanggal_mulai', $tahun)
            ->orderBy('tanggal_mulai')
            ->get()
            ->groupBy(function ($item) {
                return Carbon::parse($item->tanggal_mulai)->format('Y-m-d');
            });

        return view('umum.agenda', compact(
            'bulan',
            'tahun',
            'startOfMonth',
            'daysInMonth',
            'startDay',
            'agenda'
        ));
    }
}
