<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::latest()->paginate(12);
        return view('user.buku.index', compact('bukus'));
    }

    public function show(Buku $buku)
    {
        return view('user.buku.show', compact('buku'));
    }
}
