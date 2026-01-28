<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    public function index()
    {
        $hero = Hero::first();
        return view('admin.hero', compact('hero'));
    }

    /**
     * Update Hero Section
     */
    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'subTitle' => 'required|string',
        ]);

        $hero = Hero::first();

        if (!$hero) {
            // create jika belum ada
            Hero::create([
                'title' => $request->title,
                'subTitle' => $request->subTitle,
            ]);
        } else {
            // update jika sudah ada
            $hero->update([
                'title' => $request->title,
                'subTitle' => $request->subTitle,
            ]);
        }

        return redirect()
            ->route('admin.hero')
            ->with('swal_success', 'Hero section berhasil diperbarui');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'subTitle' => 'required|string',
        ]);

        // Pastikan hanya 1 hero global
        $hero = Hero::first();

        if ($hero) {
            return redirect()
                ->route('admin.hero')
                ->with('swal_error', 'Hero sudah ada, silakan gunakan fitur edit');
        }

        Hero::create([
            'title' => $request->title,
            'subTitle' => $request->subTitle,
        ]);

        return redirect()
            ->route('admin.hero')
            ->with('swal_success', 'Hero berhasil dibuat');
    }
}
