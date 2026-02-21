<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'bukus';
    
protected $fillable = [
    'kategori_id',
    'judul',
    'penulis',
    'penerbit',
    'tahun_terbit',
    'stok',
    'deskripsi',
    'cover',
    'file_ebook',
    ];

    // 🔴 INI YANG KAMU KURANG
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
