<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL; 
use Illuminate\Support\Str; // Import Str untuk manipulasi string

class ArticleController extends Controller
{
    /**
     * Mengambil daftar artikel dan memformat URL gambar. (Dipanggil oleh /api/articles)
     */
    public function index()
    {
        $articles = Article::latest()->get()->map(function ($item) {
            
            if ($item->image) {
                $relativePath = 'storage/' . $item->image; 
                
                // 🛑 FIX KRITIS: Mengganti spasi menjadi hyphen agar URL aman 🛑
                $safePath = Str::of($relativePath)
                                ->replace(' ', '-') 
                                ->__toString();
                
                // asset() menghasilkan URL lengkap (http://localhost:8000/storage/article/nama-file.jpg)
                $item->image_url = asset($safePath);
            } else {
                $item->image_url = '/hero-buleleng.jpg'; 
            }
            return $item;
        });

        return response()->json($articles);
    }
    
    /**
     * Mengambil detail artikel dan memformat URL gambar. (Dipanggil oleh /api/articles/{id})
     */
    public function show($id)
    {
        // 1. Cari artikel berdasarkan ID
        $article = Article::find($id);

        if (!$article) {
            // Mengembalikan 404 jika tidak ditemukan, sesuai harapan Next.js
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // 2. 🛑 WAJIB: Terapkan logika URL yang sama di sini 🛑
        if ($article->image) {
            $relativePath = 'storage/' . $article->image; 
            
            // FIX KRITIS: Mengganti spasi menjadi hyphen
            $safePath = Str::of($relativePath)
                            ->replace(' ', '-') 
                            ->__toString();
            
            $article->image_url = asset($safePath);
        } else {
            $article->image_url = url('/hero-buleleng.jpg'); 
        }

        // 3. Mengembalikan data artikel lengkap
        return response()->json($article);
    }
}