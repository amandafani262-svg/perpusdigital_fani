<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;

class LaporanController extends Controller
{
 public function index()
{
    $totalBuku = Buku::count();

    // 🔴 yang sedang dipinjam SAJA
    $totalPeminjaman = Peminjaman::where('status', 'dipinjam')->count();

    // 🟢 yang sudah dikembalikan
    $totalPengembalian = Peminjaman::where('status', 'dikembalikan')->count();

    $riwayat = Peminjaman::with(['buku', 'user'])
        ->orderBy('created_at', 'desc')
        ->get();

    return view('laporan.index', compact(
        'totalBuku',
        'totalPeminjaman',
        'totalPengembalian',
        'riwayat'
        ));
    }
}
