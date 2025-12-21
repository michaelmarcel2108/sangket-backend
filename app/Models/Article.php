<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // Sesuaikan dengan nama kolom di tabel Anda
    protected $fillable = [
        'title', 
        'desc', 
        'content', 
        'category', 
        'author', 
        'date', 
        'image_url'
    ];
}