<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class PengembalianController extends Controller
{
    /*
    |----------------------------------------------------------------------
    | INDEX (ADMIN & PETUGAS)
    | READ ONLY
    |----------------------------------------------------------------------
    */
    public function index()
    {
        $peminjamans = Peminjaman::with(['buku', 'user'])
            ->where('status', 'dikembalikan')
            ->latest()
            ->get();

        return view('pengembalian.index', compact('peminjamans'));
    }
}
