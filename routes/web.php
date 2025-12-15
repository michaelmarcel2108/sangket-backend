<?php

use Illuminate\Support\Facades\Route;
use App\Models\Article; // Panggil Model Article

Route::get('/', function () {
    return view('welcome');
});

// --- ROUTE TES DATABASE ---
Route::get('/test-data', function () {
    // Ambil semua artikel dari database
    $articles = Article::latest()->get();
    
    // Kirim data ke tampilan Blade
    return view('test-db', compact('articles'));
});