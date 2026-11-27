<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Koleksi Buku E-Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1a365d; border-bottom: 3px solid #2b6cb0; padding-bottom: 10px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #cbd5e0; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #2d3748; }
        .btn-preview { background: #dd6b20; }
        .btn-pdf { background: #e53e3e; }
        .btn-excel { background: #38a169; }
        .btn-print { background: #3182ce; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #1a365d; color: white; }
        .text-center { text-align: center; }
        .badge { padding: 4px 10px; border-radius: 10px; background: #ebf8ff; color: #2b6cb0; font-size: 12px; font-weight: bold; border: 1px solid #bee3f8; }
        .summary-box { margin-top: 20px; padding: 15px; background: #ebf8ff; border-left: 5px solid #2b6cb0; border-radius: 5px; line-height: 1.8; }

        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Laporan Inventaris Koleksi Buku E-Perpustakaan (Kategori: {{ $kategori_aktif }})</h2>

    <div class="toolbar no-print">
        <form method="GET" action="{{ url('/laporan-buku') }}">
            <label><b>Filter Kategori:</b></label>
            <select name="kategori">
                <option value="Semua" {{ $kategori_aktif == 'Semua' ? 'selected' : '' }}>Semua Kategori</option>
                @foreach ($daftar_kategori as $kat)
                    @if ($kat)
                        <option value="{{ $kat }}" {{ $kategori_aktif == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endif
                @endforeach
            </select>
            <button type="submit" class="btn btn-filter">Terapkan Filter</button>
        </form>

        <div>
            <a href="{{ url('/laporan-buku/pdf?kategori=' . urlencode($kategori_aktif) . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
            <a href="{{ url('/laporan-buku/pdf?kategori=' . urlencode($kategori_aktif) . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
            <a href="{{ url('/laporan-buku/excel?kategori=' . urlencode($kategori_aktif)) }}" class="btn btn-excel">Export Excel (CSV)</a>
            <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th class="text-center">Tahun</th>
                <th class="text-center">Kategori</th>
                <th class="text-center">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($buku as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td><b>{{ $item->judul }}</b></td>
                <td>{{ $item->penulis ?? '-' }}</td>
                <td>{{ $item->penerbit ?? '-' }}</td>
                <td class="text-center">{{ $item->tahun_terbit ?? '-' }}</td>
                <td class="text-center"><span class="badge">{{ $item->kategori ?? 'Umum' }}</span></td>
                <td class="text-center">{{ $item->stok ?? 0 }} eks</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada data buku pada kategori ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-box">
        <b>Total Judul Buku:</b> {{ $rekap['total_judul'] }} Judul <br>
        <b>Total Keseluruhan Stok Eksemplar:</b> <span style="font-size: 16px; color: #2b6cb0;"><b>{{ $rekap['total_stok'] }} Eksemplar</b></span>
    </div>
</div>
</body>
</html>