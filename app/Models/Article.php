<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // Menyesuaikan dengan nama tabel di database SQL Anda
    protected $table = 'articles';

    // Kolom yang diizinkan untuk diisi
    protected $fillable = [
        'title',
        'content',
        'image',
        'category_id',
    ];
}