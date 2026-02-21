<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        return view('petugas.dashboard', [
            // total buku
            'totalBuku' => Buku::count(),

            // buku yang MASIH dipinjam
            'totalPeminjaman' => Peminjaman::where('status', 'dipinjam')->count(),

            // buku yang SUDAH dikembalikan
            'totalPengembalian' => Peminjaman::where('status', 'dikembalikan')->count(),

            // tabel bawah (opsional: hanya yang terbaru)
            'peminjamans' => Peminjaman::with(['buku', 'user'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
