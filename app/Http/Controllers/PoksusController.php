<?php

namespace App\Http\Controllers;

use App\Models\Poksus;
use Illuminate\Http\Request;

class PoksusController extends Controller
{
    public function index()
    {
        $poksus = Poksus::first();
        return view('umum.poksus', compact('poksus'));
    }
}
