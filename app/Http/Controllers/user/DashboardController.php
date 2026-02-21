<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->search;

        $bukus = Buku::when($keyword, function ($query, $keyword) {
                    $query->where('judul', 'like', "%$keyword%")
                          ->orWhere('penulis', 'like', "%$keyword%");
                })
                ->latest()
                ->paginate(18) // ⬅️ BANYAK BUKU
                ->withQueryString();

        return view('user.dashboard', compact('bukus', 'keyword'));
    }
}
