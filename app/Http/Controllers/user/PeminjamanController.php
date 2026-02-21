<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // ===============================
    // DAFTAR PEMINJAMAN USER
    // ===============================
    public function index()
    {
        $peminjamans = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.peminjaman.index', compact('peminjamans'));
    }

    // ===============================
    // SIMPAN PENGAJUAN PEMINJAMAN
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'buku_id'        => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'catatan'        => 'nullable|string',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        // CEK STOK
        if ($buku->stok < 1) {
            return back()->with('error', 'Stok buku habis');
        }

        // USER HANYA BOLEH PINJAM 1 BUKU YANG MASIH DIPINJAM
        $cek = Peminjaman::where('user_id', Auth::id())
            ->where('status', 'dipinjam')
            ->exists();

        if ($cek) {
            return back()->with('error', 'Kembalikan buku sebelumnya dulu');
        }

        // SIMPAN DATA PEMINJAMAN
        Peminjaman::create([
           'user_id'    => Auth::id(),
           'buku_id' => $buku->id,
           'tanggal_pinjam' => $request->tanggal_pinjam, // ⬅️ FIX DI SINI
           'tgl_kembali'=> $request->tgl_kembali,
           'catatan'    => $request->catatan,
         'status'     => 'dipinjam',
        ]);

        // KURANGI STOK BUKU
        $buku->decrement('stok');

        return redirect()
            ->route('user.buku.show', $buku->id)
            ->with('success', 'Pengajuan peminjaman berhasil');
    }

    // ===============================
    // FORM PENGEMBALIAN
    // ===============================
    public function formPengembalian(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== Auth::id() || $peminjaman->status !== 'dipinjam') {
            abort(403);
        }

        return view('user.peminjaman.kembalikan', compact('peminjaman'));
    }

    // ===============================
    // SIMPAN PENGEMBALIAN + RATING
    // ===============================
    public function simpanPengembalian(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string',
        ]);

        $peminjaman->update([
            'status'      => 'dikembalikan',
            'tgl_kembali' => now(),
            'rating'      => $request->rating,
            'ulasan'      => $request->ulasan,
        ]);

        // TAMBAH STOK BUKU
        $peminjaman->buku->increment('stok');

        return redirect()
            ->route('user.peminjaman.index')
            ->with('success', 'Buku berhasil dikembalikan');
    }
}
