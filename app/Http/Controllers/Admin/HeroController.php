<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    public function index()
    {
        $hero = Hero::first();
        return view('admin.hero', compact('hero'));
    }

    /**
     * Store Hero
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string',
            'subTitle' => 'required|string',
            'image'    => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', // upload wajib saat create
        ]);

        $data = $request->only(['title','subTitle']);

        // upload image
        $data['image'] = $request->file('image')->store('hero', 'public');

        Hero::create($data);

        return redirect()
            ->route('admin.hero')
            ->with('swal_success', 'Hero berhasil dibuat');
    }

    /**
     * Update Hero
     */
    public function update(Request $request)
    {
        $request->validate([
            'title'    => 'required|string',
            'subTitle' => 'required|string',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // tidak wajib saat update
        ]);

        $hero = Hero::first();

        $data = $request->only(['title','subTitle']);

        // jika upload gambar baru
        if ($request->hasFile('image')) {

            // hapus gambar lama
            if ($hero && $hero->image) {
                Storage::disk('public')->delete($hero->image);
            }

            // upload baru
            $data['image'] = $request->file('image')->store('hero', 'public');
        }

        if (!$hero) {
            Hero::create($data);
        } else {
            $hero->update($data);
        }

        return redirect()
            ->route('admin.hero')
            ->with('swal_success', 'Hero berhasil diperbarui');
    }
}