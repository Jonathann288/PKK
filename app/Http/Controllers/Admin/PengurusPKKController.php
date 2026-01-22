<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengurusPKK;
use Illuminate\Http\Request;

class PengurusPKKController extends Controller
{
    private array $jabatanMap = [
        'Sekretariat' => ['Sekretaris', 'Sekretaris I', 'Bendahara'],
        'POKJA I' => ['Ketua Pokja I', 'Wakil Ketua Pokja I', 'Sekretaris Pokja I', 'Anggota Pokja I'],
        'POKJA II' => ['Ketua Pokja II', 'Wakil Ketua Pokja II', 'Sekretaris Pokja II', 'Anggota Pokja II'],
        'POKJA III' => [
            'Ketua Pokja III',
            'Wakil Ketua Pokja III',
            'Sekretaris Pokja III',
            'Anggota Pokja III'
        ],
        'POKJA IV' => [
            'Ketua Pokja IV',
            'Wakil Ketua Pokja IV',
            'Sekretaris Pokja IV',
            'Anggota Pokja IV'
        ],
        'POKSUS' => [
            'Ketua Poksus',
            'Wakil Ketua Poksus',
            'Sekretaris Poksus',
            'Anggota Poksus'
        ],
        'STAFF AHLI' => ['Staff Ahli']
    ];

    public function index()
    {
        $pengurus = PengurusPKK::orderBy('bagian')
            ->orderBy('urutan')
            ->get();

        return view('admin.pengurus', compact('pengurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bagian' => 'required',
            'jabatan' => 'required',
            'nama' => 'required'
        ]);

        // validasi jabatan sesuai bagian
        if (
            !isset($this->jabatanMap[$request->bagian]) ||
            !in_array($request->jabatan, $this->jabatanMap[$request->bagian])
        ) {
            return back()->with('swal_error', 'Jabatan tidak sesuai dengan bagian!');
        }

        // URUTAN OTOMATIS
        $urutan = PengurusPKK::where('bagian', $request->bagian)->max('urutan') + 1;

        PengurusPKK::create([
            'bagian' => $request->bagian,
            'jabatan' => $request->jabatan,
            'nama' => $request->nama,
            'urutan' => $urutan
        ]);

        return back()->with('swal_success', 'Data pengurus berhasil ditambahkan');
    }

    // ✅ INI YANG TADI BELUM ADA
    public function update(Request $request, $id)
    {
        $request->validate([
            'bagian' => 'required',
            'jabatan' => 'required',
            'nama' => 'required'
        ]);

        if (
            !isset($this->jabatanMap[$request->bagian]) ||
            !in_array($request->jabatan, $this->jabatanMap[$request->bagian])
        ) {
            return back()->with('swal_error', 'Jabatan tidak sesuai dengan bagian!');
        }

        $pengurus = PengurusPKK::findOrFail($id);

        $pengurus->update([
            'bagian' => $request->bagian,
            'jabatan' => $request->jabatan,
            'nama' => $request->nama
            // urutan TIDAK diubah
        ]);

        return back()->with('swal_success', 'Data pengurus berhasil diperbarui');
    }

    public function destroy($id)
    {
        PengurusPKK::findOrFail($id)->delete();
        return back()->with('swal_success', 'Data pengurus berhasil dihapus');
    }
}