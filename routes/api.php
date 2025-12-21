<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// PENTING: Baris ini wajib ada agar Laravel kenal dengan Controller
use App\Http\Controllers\Api\ArticleController; 
use App\Http\Controllers\Api\CategoryController; // 1. Tambahkan import ini
use App\Http\Controllers\Api\ImageController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// --- Route Tambahan untuk Desa Sangket ---

Route::get('/image/{filename}', [ImageController::class, 'show'])->where('filename', '.*');

// 1. Untuk mengambil SEMUA daftar berita
Route::get('/articles', [ArticleController::class, 'index']);

// 2. Untuk mengambil DETAIL satu berita berdasarkan ID
Route::get('/articles/{id}', [ArticleController::class, 'show']);

// 3. Untuk mengambil daftar CATEGORIES
// Akses di browser/Next.js: http://localhost:8000/api/categories
Route::get('/categories', [CategoryController::class, 'index']);