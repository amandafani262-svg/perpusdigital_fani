<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class role extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'role'; // sesuaikan dengan tabel kamu
    protected $primaryKey = 'id';

    protected $fillable = [
 'nama_role',
        
    ];
}
