<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Favorit;
use Illuminate\Support\Facades\Auth;

class FavoritController extends Controller
{
    // HALAMAN FAVORIT
    public function index()
    {
        $favorits = Favorit::with('buku')
            ->where('user_id', Auth::id())
            ->get();

        return view('user.favorit.index', compact('favorits'));
    }

    // SIMPAN FAVORIT
    public function store(Buku $buku)
    {
        // Cegah dobel favorit
        if (Favorit::where('user_id', Auth::id())
            ->where('buku_id', $buku->id)
            ->exists()) {
            return back();
        }

        Favorit::create([
            'user_id' => Auth::id(),   // ✅ INI YANG TADI KURANG
            'buku_id' => $buku->id,
        ]);

        return back();
    }
}
