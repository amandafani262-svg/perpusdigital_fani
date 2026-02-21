<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'kategoris';

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'nama_kategori',
    ];

    /**
     * Relasi: satu kategori punya banyak buku
     */
    public function bukus()
    {
        return $this->hasMany(Buku::class, 'kategori_id');
    }
}
