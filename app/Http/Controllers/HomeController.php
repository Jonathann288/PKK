<?php

namespace App\Http\Controllers;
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

}
