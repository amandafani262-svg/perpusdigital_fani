<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $bukus = Buku::with('kategori')->latest()->get();
        return view('buku.index', compact('bukus'));
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
          $kategoris = Kategori::all();
    return view('buku.create', compact('kategoris'));
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id'  => 'required|exists:kategoris,id',
            'judul'        => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4',
            'stok'         => 'required|integer|min:1',
            'deskripsi'    => 'nullable|string',
            'cover'        => 'required|image|max:5120',
            'file_ebook'   => 'nullable|mimes:pdf|max:10240', // 👈 EBOOK
        ]);

        // ===== COVER =====
        $coverPath = $request->file('cover')->store('cover-buku', 'public');

        // ===== EBOOK =====
        $ebookPath = null;
        if ($request->hasFile('file_ebook')) {
            $ebookPath = $request->file('file_ebook')->store('ebooks', 'public');
        }

        Buku::create([
            'kategori_id'  => $request->kategori_id,
            'judul'        => $request->judul,
            'penulis'      => $request->penulis,
            'penerbit'     => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok'         => $request->stok,
            'deskripsi'    => $request->deskripsi,
            'cover'        => $coverPath,
            'file_ebook'   => $ebookPath, // 👈 SIMPAN EBOOK
        ]);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategoris = Kategori::all();

        return view('buku.edit', compact('buku', 'kategoris'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'kategori_id'  => 'required|exists:kategoris,id',
            'judul'        => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4',
            'stok'         => 'required|integer|min:1',
            'deskripsi'    => 'nullable|string',
            'cover'        => 'nullable|image|max:5120',
            'file_ebook'   => 'nullable|mimes:pdf|max:10240',
        ]);

        // ===== COVER =====
        if ($request->hasFile('cover')) {
            if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }
            $buku->cover = $request->file('cover')->store('cover-buku', 'public');
        }

        // ===== EBOOK =====
        if ($request->hasFile('file_ebook')) {
            if ($buku->file_ebook && Storage::disk('public')->exists($buku->file_ebook)) {
                Storage::disk('public')->delete($buku->file_ebook);
            }
            $buku->file_ebook = $request->file('file_ebook')->store('ebooks', 'public');
        }

        $buku->update([
            'kategori_id'  => $request->kategori_id,
            'judul'        => $request->judul,
            'penulis'      => $request->penulis,
            'penerbit'     => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok'         => $request->stok,
            'deskripsi'    => $request->deskripsi,
            'cover'        => $buku->cover,
            'file_ebook'   => $buku->file_ebook,
        ]);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil diperbarui');
    }

    // =========================
    // DESTROY
    // =========================
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
            Storage::disk('public')->delete($buku->cover);
        }

        if ($buku->file_ebook && Storage::disk('public')->exists($buku->file_ebook)) {
            Storage::disk('public')->delete($buku->file_ebook);
        }

        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus');
    }
}
