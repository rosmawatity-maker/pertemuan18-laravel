<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QA & Error Handling E-Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f7; padding: 30px; }
        .container { max-width: 960px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { color: #1e3799; margin-top: 0; border-bottom: 2px solid #38ada9; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 14px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #1e3799; color: white; white-space: nowrap; }
        .col-nowrap { white-space: nowrap; }
        .badge-ok, .badge-habis { display: inline-block; white-space: nowrap; color: white; padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-ok { background: #27ae60; }
        .badge-habis { background: #e74c3c; }
        .aksi-group { display: flex; gap: 6px; align-items: center; }
        .btn { display: inline-block; white-space: nowrap; padding: 7px 13px; background: #1e3799; color: white; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: 500; }
        .btn:hover { background: #0c2461; }
        .btn-debug { background: #8e44ad; }
        .btn-debug:hover { background: #6c3483; }
    </style>
</head>
<body>
    <div class="container">
        <div style="background: #ffeaa7; color: #2d3436; padding: 8px 12px; border-radius: 6px; font-size: 13px; font-weight: bold; text-align: center; margin-bottom: 15px; border: 1px dashed #fdcb6e;">
            Haiii ini web aku Rosee ✨
        </div>

        <h2>Quality Assurance (QA) Peminjaman Buku E-Perpustakaan</h2>
        <p>Uji skenario transaksi peminjaman normal, stok kosong (Try-Catch), debugging, dan error 404:</p>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi Uji QA</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($buku as $kode => $item)
                    <tr>
                        <td class="col-nowrap"><b>{{ $kode }}</b></td>
                        <td>{{ $item['judul'] }}</td>
                        <td>{{ $item['penulis'] }}</td>
                        <td class="col-nowrap">
                            @if ($item['stok'] > 0)
                                <span class="badge-ok">{{ $item['stok'] }} Tersedia</span>
                            @else
                                <span class="badge-habis">0 (Habis)</span>
                            @endif
                        </td>
                        <td class="col-nowrap">
                            <div class="aksi-group">
                                <a href="{{ url('/perpus-qa/pinjam/' . $kode) }}" class="btn">Pinjam Buku</a>
                                <a href="{{ url('/perpus-qa/pinjam/' . $kode . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p style="margin-top: 20px; font-size: 14px;">
            <b>Uji Error 404:</b> <a href="{{ url('/perpus-qa/pinjam/BK999') }}">Klik di sini untuk menguji Kode Buku tidak terdaftar (BK999)</a>
        </p>
    </div>
</body>
</html>