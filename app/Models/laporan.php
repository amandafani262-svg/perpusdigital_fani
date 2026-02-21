<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class laporan  extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'laporans'; // sesuaikan dengan migration
    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'buku_id',
        'rating',
        'ulasan'
    ];
}
