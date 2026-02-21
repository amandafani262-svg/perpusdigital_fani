<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Buku;

class Peminjaman extends Model
{
    protected $table = 'peminjamans'; // 🔥 INI KUNCI NYA

 protected $fillable = [
    'user_id',
    'buku_id',
    'tanggal_pinjam',
    'tgl_kembali',
    'status',
    'rating',
    'ulasan',
];


    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}

