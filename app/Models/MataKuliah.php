<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    // Hubungkan dengan tabel yang sudah ada
    protected $table = 'mata_kuliah';

    // Kolom yang bisa diisi lewat create()
    protected $fillable = [
        'nama_mk',
        'sks',
    ];
}
