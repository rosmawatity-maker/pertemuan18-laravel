<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak & Informasi Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; color: #333; }
        .card { max-width: 600px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 5px solid #2b6cb0; }
        h2 { margin-top: 0; color: #1a365d; }
        p { line-height: 1.7; }
        .btn { display: inline-block; margin-top: 15px; padding: 9px 16px; background: #2b6cb0; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Unit Perpustakaan Fakultas Ilmu Komputer</h2>
        <p><b>Alamat:</b> Jl. Raya Puspitek No. 10, Gedung Fakultas Ilmu Komputer, Tangerang Selatan</p>
        <p><b>Email Resmi:</b> perpustakaan@fikom.ac.id</p>
        <p><b>Telepon / WhatsApp:</b> (021) 7412566</p>
        <p><b>Jam Operasional:</b> Senin – Sabtu, 08.00 – 17.00 WIB</p>
        <a href="{{ url('/laporan-buku') }}" class="btn">Lihat Laporan Koleksi Buku</a>
    </div>
</body>
</html>