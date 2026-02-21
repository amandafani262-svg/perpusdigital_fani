<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // tampilkan semua peminjaman
    public function index()
    {
        $peminjamans = Peminjaman::with(['user','buku'])->get();
        return view('petugas.peminjaman.index', compact('peminjamans'));
    }

    // proses pengembalian
    public function kembali($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status === 'dikembalikan') {
            return back();
        }

        // update status
        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
        ]);

        // stok buku bertambah
        $buku = Buku::find($peminjaman->buku_id);
        $buku->increment('stok');

        return back()->with('success', 'Buku berhasil dikembalikan');
    }
}
