<?php

namespace App\Http\Controllers;

use App\Models\atributMars;
use Illuminate\Http\Request;

class AtributMarsPKKController extends Controller
{
    public function index()
    {
        $atributMars = atributMars::first();
        return view('umum.atribut', compact('atributMars'));
    }
}
