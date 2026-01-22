<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AgendaController extends Controller
{
    /**
     * Kalender Agenda + Detail per Tanggal
     */
    public function index(Request $request)
    {
        // ================= PARAMETER =================
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);
        $tanggalAktif = $request->get('tanggal'); // yyyy-mm-dd (optional)

        // ================= WAKTU =================
        $startOfMonth = Carbon::create($tahun, $bulan, 1);
        $daysInMonth = $startOfMonth->daysInMonth;
        $startDay = $startOfMonth->dayOfWeek; // 0 = Minggu

        // ================= AGENDA BULAN INI =================
        $agenda = Agenda::whereMonth('tanggal_mulai', $bulan)
            ->whereYear('tanggal_mulai', $tahun)
            ->orderBy('tanggal_mulai')
            ->get()
            ->groupBy(fn($item) => $item->tanggal_mulai->format('Y-m-d'));

        // ================= AGENDA PER TANGGAL =================
        $agendaTanggal = null;

        if ($tanggalAktif) {
            $agendaTanggal = Agenda::whereDate('tanggal_mulai', $tanggalAktif)
                ->orderBy('tanggal_mulai')
                ->get();
        }

        return view('admin.agenda', compact(
            'bulan',
            'tahun',
            'startOfMonth',
            'daysInMonth',
            'startDay',
            'agenda',
            'agendaTanggal',
            'tanggalAktif'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,publish',
        ]);

        Agenda::create([
            'judul' => $request->judul,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        // balik ke kalender di bulan yang sama
        return redirect()->route('admin.agenda', [
            'bulan' => \Carbon\Carbon::parse($request->tanggal_mulai)->month,
            'tahun' => \Carbon\Carbon::parse($request->tanggal_mulai)->year,
            'tanggal' => $request->tanggal_mulai,
        ])->with('success', 'Agenda berhasil ditambahkan');
    }

    public function update(Request $request, Agenda $agenda)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,publish',
        ]);

        $agenda->update($request->only([
            'judul',
            'tanggal_mulai',
            'tanggal_selesai',
            'lokasi',
            'deskripsi',
            'status',
        ]));

        return redirect()->route('admin.agenda', [
            'bulan' => Carbon::parse($agenda->tanggal_mulai)->month,
            'tahun' => Carbon::parse($agenda->tanggal_mulai)->year,
            'tanggal' => Carbon::parse($agenda->tanggal_mulai)->format('Y-m-d'),
        ])->with('success', 'Agenda berhasil diperbarui');
    }

    public function destroy(Agenda $agenda)
    {
        $tanggal = Carbon::parse($agenda->tanggal_mulai);

        $agenda->delete();

        return redirect()->route('admin.agenda', [
            'bulan' => $tanggal->month,
            'tahun' => $tanggal->year,
            'tanggal' => $tanggal->format('Y-m-d'),
        ])->with('success', 'Agenda berhasil dihapus');
    }


}
