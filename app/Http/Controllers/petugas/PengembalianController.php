<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class PengembalianController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['buku', 'user'])
            ->whereNotNull('tgl_kembali')
            ->latest()
            ->get();

        return view('pengembalian.index', compact('peminjamans'));
    }
}
