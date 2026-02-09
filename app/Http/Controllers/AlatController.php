<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::latest()->get();
        return view('alat.index', compact('alats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
        ]);

        Alat::create([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'status' => 'tersedia',
        ]);

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil ditambahkan');
    }

    public function destroy($id)
    {
        Alat::findOrFail($id)->delete();

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil dihapus');
    }
}
