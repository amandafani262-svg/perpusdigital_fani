<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX (ADMIN & PETUGAS)
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $bukus = Buku::where('stok', '>', 0)->get();

        $peminjamans = Peminjaman::with(['buku', 'user'])
            ->latest()
            ->get();

        return view('peminjaman.index', compact('bukus', 'peminjamans'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE (ADMIN & PETUGAS)
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'buku_id'         => 'required|exists:bukus,id',
            'tanggal_pinjam'  => 'required|date',
            'tgl_kembali'     => 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        DB::transaction(function () use ($request) {

            $buku = Buku::lockForUpdate()->findOrFail($request->buku_id);

            if ($buku->stok < 1) {
                abort(400, 'Stok buku habis');
            }

            Peminjaman::create([
                'user_id'         => auth()->id(),
                'buku_id'         => $buku->id,
                'tanggal_pinjam'  => $request->tanggal_pinjam,
                'tgl_kembali'     => $request->tgl_kembali, // ✅ FIX
                'status'          => 'dipinjam',
            ]);

            $buku->decrement('stok');
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil disimpan');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT (ADMIN & PETUGAS)
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status === 'dikembalikan') {
            abort(403, 'Buku sudah dikembalikan');
        }

        $bukus = Buku::all();

        return view('peminjaman.edit', compact('peminjaman', 'bukus'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE (ADMIN & PETUGAS)
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            'buku_id'         => 'required|exists:bukus,id',
            'tanggal_pinjam'  => 'required|date',
            'tgl_kembali'     => 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        DB::transaction(function () use ($request, $id) {

            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status === 'dikembalikan') {
                abort(403, 'Buku sudah dikembalikan');
            }

            // Jika buku diganti
            if ($peminjaman->buku_id != $request->buku_id) {

                // kembalikan stok buku lama
                Buku::where('id', $peminjaman->buku_id)->increment('stok');

                // kurangi stok buku baru
                $bukuBaru = Buku::lockForUpdate()->findOrFail($request->buku_id);

                if ($bukuBaru->stok < 1) {
                    abort(400, 'Stok buku baru habis');
                }

                $bukuBaru->decrement('stok');
            }

            $peminjaman->update([
                'buku_id'         => $request->buku_id,
                'tanggal_pinjam'  => $request->tanggal_pinjam,
                'tgl_kembali'     => $request->tgl_kembali, // ✅ FIX
            ]);
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui');
    }

    /*
    |--------------------------------------------------------------------------
    | KEMBALIKAN BUKU (ADMIN & PETUGAS)
    |--------------------------------------------------------------------------
    */
    public function kembalikan($id)
    {
        DB::transaction(function () use ($id) {

            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status === 'dikembalikan') {
                abort(400, 'Buku sudah dikembalikan');
            }

            Buku::where('id', $peminjaman->buku_id)->increment('stok');

            $peminjaman->update([
                'status'      => 'dikembalikan',
                'tgl_kembali' => now(), // ✅ FIX PALING PENTING
            ]);
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Buku berhasil dikembalikan');
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY (ADMIN SAJA)
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses');
        }

        DB::transaction(function () use ($id) {

            $peminjaman = Peminjaman::findOrFail($id);

            Buku::where('id', $peminjaman->buku_id)->increment('stok');

            $peminjaman->delete();
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus');
    }
}
