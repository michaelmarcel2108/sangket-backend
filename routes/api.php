<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// PENTING: Baris ini wajib ada agar Laravel kenal dengan Controller Article
use App\Http\Controllers\Api\ArticleController; 

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// --- Route Tambahan untuk Desa Sangket ---

// 1. Untuk mengambil SEMUA daftar berita
// Akses di browser/Next.js: http://localhost:8000/api/articles
Route::get('/articles', [ArticleController::class, 'index']);

// 2. Untuk mengambil DETAIL satu berita berdasarkan ID
// Akses di browser/Next.js: http://localhost:8000/api/articles/1
Route::get('/articles/{id}', [ArticleController::class, 'show']);