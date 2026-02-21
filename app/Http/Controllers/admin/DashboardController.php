<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // CARD STATISTIK
        $totalBuku = Buku::count();
        $totalUser = User::where('role', 'user')->count();

        $totalPeminjaman = Peminjaman::where('status', 'dipinjam')->count();
        $totalPengembalian = Peminjaman::where('status', 'dikembalikan')->count();

        // DATA GRAFIK BULANAN
        $bulan = [];
        $dataPinjam = [];
        $dataKembali = [];

        for ($i = 1; $i <= 12; $i++) {
            $bulan[] = Carbon::create()->month($i)->translatedFormat('F');

            $dataPinjam[] = Peminjaman::whereMonth('created_at', $i)
                ->where('status', 'dipinjam')
                ->count();

            $dataKembali[] = Peminjaman::whereMonth('created_at', $i)
                ->where('status', 'dikembalikan')
                ->count();
        }

        return view('dashboard', compact(
            'totalBuku',
            'totalUser',
            'totalPeminjaman',
            'totalPengembalian',
            'bulan',
            'dataPinjam',
            'dataKembali'
        ));
    }
}
