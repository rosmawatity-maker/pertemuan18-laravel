<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanBukuController extends Controller
{
    // Mengambil data buku dari database dengan filter kategori
    private function ambilDataBuku($kategori = 'Semua')
    {
        $query = Buku::query();

        if ($kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        return $query->orderBy('judul', 'asc')->get();
    }

    // Menghitung total judul buku dan total stok eksemplar
    private function hitungRekap($dataBuku)
    {
        return [
            'total_judul' => $dataBuku->count(),
            'total_stok' => $dataBuku->sum('stok')
        ];
    }

    // 1. Halaman Utama Laporan Buku (/laporan-buku)
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $daftarKategori = Buku::select('kategori')->distinct()->pluck('kategori');
        $buku = $this->ambilDataBuku($kategori);
        $rekap = $this->hitungRekap($buku);

        return view('laporan_buku_index', [
            'buku' => $buku,
            'daftar_kategori' => $daftarKategori,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap
        ]);
    }

    // 2. Export PDF Laporan E-Perpustakaan (/laporan-buku/pdf)
    public function exportPdf(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $mode = $request->query('mode', 'download');
        $buku = $this->ambilDataBuku($kategori);
        $rekap = $this->hitungRekap($buku);

        $pdf = Pdf::loadView('laporan_buku_pdf', [
            'buku' => $buku,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y')
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Koleksi-Buku-' . $kategori . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Excel / CSV UTF-8 BOM (/laporan-buku/excel)
    public function exportExcel(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $buku = $this->ambilDataBuku($kategori);
        $rekap = $this->hitungRekap($buku);

        $nama_file = 'Laporan-Koleksi-Buku-' . $kategori . '-' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($buku, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar terbaca rapi di Microsoft Excel & Google Sheets
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Kolom
            fputcsv($handle, ['No', 'Judul Buku', 'Penulis', 'Penerbit', 'Tahun', 'Kategori', 'Stok Eksemplar'], ';');

            // Isi Data Buku
            $no = 1;
            foreach ($buku as $item) {
                fputcsv($handle, [
                    $no++,
                    $item->judul,
                    $item->penulis ?? '-',
                    $item->penerbit ?? '-',
                    $item->tahun_terbit ?? '-',
                    $item->kategori ?? 'Umum',
                    $item->stok ?? 0
                ], ';');
            }

            // Rekapitulasi Total
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', '', '', 'TOTAL JUDUL BUKU', $rekap['total_judul']], ';');
            fputcsv($handle, ['', '', '', '', '', 'TOTAL STOK EKSEMPLAR', $rekap['total_stok']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}