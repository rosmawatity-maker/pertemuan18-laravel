<?php

namespace Tests\Feature;

use Tests\TestCase;

class PerpusQaTest extends TestCase
{
    public function test_skenario_normal_halaman_dan_peminjaman_buku_berhasil(): void
    {
        $responseIndex = $this->get('/perpus-qa');
        $responseIndex->assertStatus(200);
        $responseIndex->assertSee('Quality Assurance (QA) Peminjaman Buku E-Perpustakaan');

        $responsePinjam = $this->get('/perpus-qa/pinjam/BK01');
        $responsePinjam->assertStatus(200);
        $responsePinjam->assertSee('Peminjaman Berhasil Diproses');
        $responsePinjam->assertSee('4 eksemplar');
    }

    public function test_skenario_penanganan_error_saat_stok_buku_habis(): void
    {
        $response = $this->get('/perpus-qa/pinjam/BK03');
        $response->assertStatus(200);
        $response->assertSee('sedang habis (0 eksemplar)');
    }

    public function test_skenario_negatif_kode_buku_tidak_terdaftar_error_404(): void
    {
        $response = $this->get('/perpus-qa/pinjam/BK999');
        $response->assertStatus(404);
    }
}