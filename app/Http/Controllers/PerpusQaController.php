<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerpusQaController extends Controller
{
    private $katalog_buku = [
        'BK01' => [
            'judul' => 'Pemrograman Web Lanjut dengan Laravel',
            'penulis' => 'Septa, S.Kom., M.Kom.',
            'stok' => 5
        ],
        'BK02' => [
            'judul' => 'Arsitektur RESTful API Modern',
            'penulis' => 'Rina Wijaya, M.T.',
            'stok' => 2
        ],
        'BK03' => [
            'judul' => 'Software Quality Assurance & Testing',
            'penulis' => 'Dr. Budi Santoso',
            'stok' => 0
        ]
    ];

    public function index()
    {
        return view('perpus_qa_index', [
            'buku' => $this->katalog_buku
        ]);
    }

    public function pinjam(Request $request, $kode)
    {
        $kode = strtoupper($kode);

        if (!isset($this->katalog_buku[$kode])) {
            Log::warning("Percobaan akses kode buku tidak terdaftar: {$kode}");
            abort(404, "Buku dengan kode {$kode} tidak ditemukan di katalog E-Perpustakaan.");
        }

        $item = $this->katalog_buku[$kode];

        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Inspeksi data buku sebelum transaksi peminjaman',
                'kode_buku' => $kode,
                'detail_buku' => $item
            ]);
        }

        try {
            if ($item['stok'] <= 0) {
                throw new \Exception("Stok buku '{$item['judul']}' sedang habis (0 eksemplar). Transaksi peminjaman dibatalkan.");
            }

            $sisa_stok = $item['stok'] - 1;
            Log::info("Peminjaman buku berhasil untuk kode: {$kode}", ['sisa_stok' => $sisa_stok]);

            return view('perpus_qa_hasil', [
                'kode' => $kode,
                'item' => $item,
                'sisa_stok' => $sisa_stok,
                'pesan_error' => null
            ]);
        } catch (\Throwable $e) {
            Log::error("Gagal memproses peminjaman buku {$kode}: " . $e->getMessage());

            return view('perpus_qa_hasil', [
                'kode' => $kode,
                'item' => $item,
                'sisa_stok' => 0,
                'pesan_error' => $e->getMessage()
            ]);
        }
    }
}