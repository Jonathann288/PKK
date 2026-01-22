<?php

namespace App\Http\Controllers;

use App\Models\sekretariat;
use Illuminate\Http\Request;

class SekretariatController extends Controller
{
    public function index()
    {
        $sekretariat = sekretariat::first();
        return view('umum.sekretariat', compact('sekretariat'));
    }
}
