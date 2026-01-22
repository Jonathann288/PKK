<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Http\Request;

class DownloadPublicController extends Controller
{


    public function index(Request $request)
    {
        $query = Download::query();

        // SEARCH
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->q . '%')
                    ->orWhere('deskripsi', 'like', '%' . $request->q . '%');
            });
        }

        $downloads = $query->latest()
            ->paginate(9)
            ->withQueryString();

        return view('umum.download', compact('downloads'));
    }

}
