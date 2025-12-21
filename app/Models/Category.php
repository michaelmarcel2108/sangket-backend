<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Jika nama tabel di database Anda bukan 'categories', aktifkan baris di bawah ini:
    // protected $table = 'nama_tabel_anda';

    protected $fillable = ['name']; // Sesuaikan dengan kolom nama kategori Anda
}