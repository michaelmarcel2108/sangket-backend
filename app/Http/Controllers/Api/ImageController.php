<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ImageController extends Controller
{
    public function show($filename)
        {
            // 1. Decode URL (Mengubah %20 menjadi spasi)
            $decoded = rawurldecode($filename);
            
            // 2. Bersihkan path dari backslash (\)
            $cleanPath = str_replace('\\', '/', $decoded);

            // 3. Gunakan disk 'public' agar otomatis mengarah ke storage/app/public/
            // Dengan disk('public'), Anda tidak perlu menambahkan string 'public/' lagi.
            if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath)) {
                return response()->json([
                    'error' => 'File tidak ditemukan',
                    'path_debug' => $cleanPath,
                    'full_path_dicari' => storage_path('app/public/' . $cleanPath) // Untuk membantu Anda cek folder fisik
                ], 404);
            }

            $file = \Illuminate\Support\Facades\Storage::disk('public')->get($cleanPath);
            $type = \Illuminate\Support\Facades\Storage::disk('public')->mimeType($cleanPath);

            return response($file, 200)->header('Content-Type', $type);
        }
}