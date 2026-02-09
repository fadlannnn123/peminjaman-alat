<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /**
     * Tampilkan daftar peminjaman
     */
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])
            ->latest()
            ->get();

        return view('peminjaman.index', compact('peminjamans'));
    }

    /**
     * Form tambah peminjaman
     */
    public function create()
    {
        $alats = Alat::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('alats'));
    }

    /**
     * Simpan peminjaman (PINJAM ALAT)
     */
    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        if ($alat->stok < 1) {
            return back()->with('error', 'Stok alat habis');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $alat->id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'dipinjam',
        ]);

        // kurangi stok
        $alat->decrement('stok');

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil');
    }

    /**
     * Kembalikan alat
     */
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Alat sudah dikembalikan');
        }

        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
        ]);

        // tambah stok alat
        $peminjaman->alat->increment('stok');

        return back()->with('success', 'Alat berhasil dikembalikan');
    }

    /**
     * Hapus data (optional)
     */
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return back()->with('success', 'Data peminjaman dihapus');
    }
}
