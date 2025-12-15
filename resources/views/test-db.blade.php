<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Data Database</title>
    <style>
        body { font-family: sans-serif; padding: 40px; background: #f4f4f4; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; border-bottom: 2px solid #27ae60; padding-bottom: 10px; }
        .card { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; }
        .card h3 { margin-top: 0; color: #2980b9; }
        .label { font-weight: bold; color: #555; }
        .empty { text-align: center; color: #888; padding: 20px; }
        img { max-width: 200px; height: auto; border-radius: 4px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Data Artikel dari Database</h1>
    <p>Halaman ini untuk mengecek apakah Laravel berhasil membaca tabel <code>articles</code>.</p>

    @if($articles->count() > 0)
        @foreach($articles as $item)
            <div class="card">
                <h3>ID: {{ $item->id }} - {{ $item->title }}</h3>
                
                <p><span class="label">Kategori ID:</span> {{ $item->category_id }}</p>
                <p><span class="label">Tanggal:</span> {{ $item->created_at }}</p>
                
                <div>
                    <span class="label">Isi Konten:</span><br>
                    {{-- Batasi teks biar tidak kepanjangan --}}
                    {!! Str::limit($item->content, 150) !!}
                </div>

                @if($item->image)
                    <br>
                    <span class="label">Preview Gambar:</span><br>
                    {{-- Tampilkan gambar menggunakan storage link --}}
                    <img src="{{ asset('storage/' . $item->image) }}" alt="Gambar">
                @endif
            </div>
        @endforeach
    @else
        <div class="empty">
            <h3>Belum ada data artikel.</h3>
            <p>Silakan cek database phpMyAdmin Anda (tabel <code>articles</code>) atau lakukan insert data dummy.</p>
        </div>
    @endif
</div>

</body>
</html>