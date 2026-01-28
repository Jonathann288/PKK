<?php

namespace App\Http\Controllers;
use App\Models\Berita;
use App\Models\Hero;
use App\Models\KataSambutan;
use App\Models\sejarah;
use App\Models\tentang;
use App\Models\VisiMisi;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function visiMisi()
    {
        $visimisi = VisiMisi::first(); // karena hanya 1 data

        return view('umum.visi-misi', compact('visimisi'));
    }

    public function tentang()
    {
        $tentang = tentang::first(); // karena hanya 1 data

        return view('umum.tentangPKK', compact('tentang'));
    }

    public function sejarahSingkat()
    {
        $sejarah = sejarah::first();
        return view('umum.sejarahSingkat', compact('sejarah'));
    }

    public function home()
    {
        $hero = Hero::latest()->first();
        $sambutan = KataSambutan::latest()->first();
        $berita = Berita::latest()
            ->where('status', 'publish') // kalau ada kolom status
            ->take(10) // jumlah berita
            ->get();


        return view('umum.index', compact('hero', 'sambutan', 'berita'));
    }

    public function detailSambutan()
    {
        $sambutan = KataSambutan::firstOrFail();
        return view('umum.sambutan-detail', compact('sambutan'));
    }

}
