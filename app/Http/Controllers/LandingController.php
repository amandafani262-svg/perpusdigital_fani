<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class LandingController extends Controller
{
    public function index()
    {
        // JIKA SUDAH LOGIN → ARAHKAN KE DASHBOARD SESUAI ROLE
        if (auth()->check()) {
            return match (auth()->user()->role) {
                'admin'   => redirect()->route('admin.dashboard'),
                'petugas' => redirect()->route('petugas.dashboard'),
                default   => redirect()->route('user.dashboard'),
            };
        }

        // BELUM LOGIN → TAMPILKAN LANDING PAGE
        $bukus = Buku::latest()->take(4)->get();

        return view('landing', compact('bukus'));
    }
}
