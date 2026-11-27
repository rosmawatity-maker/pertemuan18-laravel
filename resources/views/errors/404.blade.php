<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - Halaman atau Data Tidak Ditemukan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; text-align: center; padding-top: 60px; color: #333; }
        .error-card { max-width: 520px; margin: auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #e74c3c; }
        h1 { font-size: 64px; margin: 0; color: #e74c3c; }
        h3 { margin-top: 10px; color: #2c3e50; }
        p { color: #666; line-height: 1.6; }
        .pesan-khusus { background: #fdf2e9; color: #d35400; padding: 10px; border-radius: 6px; font-weight: bold; margin: 15px 0; }
        .btn { display: inline-block; margin: 8px 4px 0; padding: 10px 16px; background: #2c3e50; color: white; text-decoration: none; border-radius: 6px; font-size: 13px; }
        .btn-perpus { background: #1e3799; }
    </style>
</head>
<body>
    <div class="error-card">
        <div style="background: #ffeaa7; color: #2d3436; padding: 8px 12px; border-radius: 6px; font-size: 13px; font-weight: bold; text-align: center; margin-bottom: 15px; border: 1px dashed #fdcb6e;">
            Haiii ini web aku Rosee ✨
        </div>

        <h1>404</h1>
        <h3>Oops! Data atau Halaman Tidak Ditemukan</h3>

        @if ($exception->getMessage())
            <div class="pesan-khusus">
                Detail: {{ $exception->getMessage() }}
            </div>
        @else
            <p>Alamat URL yang kamu tuju tidak tersedia di dalam sistem kami.</p>
        @endif

        <a href="{{ url('/uji-nilai') }}" class="btn">&laquo; Ke Kalkulator IP (Latihan)</a>
        <a href="{{ url('/perpus-qa') }}" class="btn btn-perpus">&laquo; Ke QA Perpustakaan (Tugas)</a>
    </div>
</body>
</html>