<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category; // Pastikan model Category sudah ada
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Mengambil semua data kategori dari database
        $categories = Category::all();

        // Mengembalikan data dalam bentuk JSON
        return response()->json($categories);
    }
}