<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        // Ambil semua artikel dari database, urutkan dari yang terbaru
        $articles = Article::latest()->get()->map(function ($item) {
            // Tambahkan URL lengkap untuk gambar agar Next.js bisa membacanya
            if ($item->image) {
                // Asumsi: gambar disimpan di folder 'storage/app/public'
                $item->image_url = url('storage/' . $item->image);
            }
            return $item;
        });

        return response()->json($articles);
    }

    public function show($id)
    {
        // Cari artikel berdasarkan ID
        $article = Article::find($id);

        if (!$article) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // Tambahkan URL gambar untuk detail juga
        if ($article->image) {
            $article->image_url = url('storage/' . $article->image);
        }

        return response()->json($article);
    }
}