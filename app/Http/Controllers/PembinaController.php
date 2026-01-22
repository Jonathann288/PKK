<?php

namespace App\Http\Controllers;

use App\Models\pembinaPKK;
use Illuminate\Http\Request;

class PembinaController extends Controller
{
    public function pembina()
    {
        $pembina = pembinaPKK::first();
        return view('umum.profilKetuaPembina', compact('pembina'));
    }
}
