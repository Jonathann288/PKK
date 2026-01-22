<?php

namespace App\Http\Controllers;

use App\Models\pemimpinPKK;
use App\Models\pengurusPKK;
use Illuminate\Http\Request;

class PemimpinPengurusController extends Controller
{
    public function index()
    {
        $pemimpin = pemimpinPKK::first();
        $pengurus = PengurusPKK::orderBy('bagian')->orderBy('urutan')->get()->groupBy('bagian');

        return view('umum.profilKetuaPengurus', compact('pemimpin', 'pengurus'));
    }

}
