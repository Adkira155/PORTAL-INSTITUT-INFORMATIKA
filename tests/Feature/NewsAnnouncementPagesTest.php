<?php

namespace Tests\Feature;

use Tests\TestCase;

class NewsAnnouncementPagesTest extends TestCase
{
    public function test_daftar_berita_menampilkan_enam_berita_pertama(): void
    {
        $response = $this->get('/berita');

        $response->assertOk();
        $response->assertSee('Berita Kampus');
        $response->assertSee('Simposium Nasional Kecerdasan Buatan 2026 Hadirkan 18 Peneliti');
        $response->assertSee('Menampilkan 1–6 dari 18 berita');
        $response->assertSee('aria-label="Paginasi daftar berita"', false);
    }

    public function test_berita_halaman_kedua_menampilkan_berita_berikutnya(): void
    {
        $response = $this->get('/berita?page=2');

        $response->assertOk();
        $response->assertSee('Menampilkan 7–12 dari 18 berita');
        $response->assertSee('Kuliah Umum Arsitektur Perangkat Lunak Skala Besar');
    }

    public function test_detail_berita_menampilkan_judul_tanggal_penulis_dan_isi(): void
    {
        $response = $this->get('/berita/simposium-nasional-kecerdasan-buatan-2026');

        $response->assertOk();
        $response->assertSee('Simposium Nasional Kecerdasan Buatan 2026 Hadirkan 18 Peneliti Lintas Universitas');
        $response->assertSee('20 Desember 2026');
        $response->assertSee('Oleh Dr. Ratna Permata');
        $response->assertSee('Institut Informatika menyelenggarakan Simposium Nasional Kecerdasan Buatan 2026');
        $response->assertSee('Kembali ke Berita');
    }

    public function test_slug_berita_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/berita/slug-berita-tidak-ada')->assertNotFound();
    }

    public function test_daftar_pengumuman_menampilkan_sepuluh_pengumuman_pertama(): void
    {
        $response = $this->get('/pengumuman');

        $response->assertOk();
        $response->assertSee('Pengumuman Kampus');
        $response->assertSee('Pembukaan Pendaftaran Mahasiswa Baru Gelombang I Tahun Akademik 2027/2028');
        $response->assertSee('Menampilkan 1–10 dari 12 pengumuman');
        $response->assertSee('aria-label="Paginasi daftar pengumuman"', false);
        $response->assertDontSee('<img', false);
    }

    public function test_pengumuman_halaman_kedua_menampilkan_sisa_pengumuman(): void
    {
        $response = $this->get('/pengumuman?page=2');

        $response->assertOk();
        $response->assertSee('Menampilkan 11–12 dari 12 pengumuman');
        $response->assertSee('Penerimaan Anggota Baru Organisasi Kemahasiswaan');
    }

    public function test_detail_pengumuman_menampilkan_isi_tanpa_gambar(): void
    {
        $response = $this->get('/pengumuman/pembukaan-pendaftaran-mahasiswa-baru-gelombang-i-2027-2028');

        $response->assertOk();
        $response->assertSee('Pembukaan Pendaftaran Mahasiswa Baru Gelombang I Tahun Akademik 2027/2028');
        $response->assertSee('24 Desember 2026');
        $response->assertSee('Pendaftaran mahasiswa baru gelombang I tahun akademik 2027/2028 dibuka mulai 24 Desember 2026');
        $response->assertSee('Kembali ke Pengumuman');
        $response->assertDontSee('<img', false);
    }

    public function test_slug_pengumuman_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/pengumuman/slug-pengumuman-tidak-ada')->assertNotFound();
    }

    public function test_beranda_memakai_data_berita_dan_pengumuman_yang_sama(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Simposium Nasional Kecerdasan Buatan 2026');
        $response->assertSee('Pembukaan Pendaftaran Mahasiswa Baru Gelombang I Tahun Akademik 2027/2028');
        $response->assertSee(route('berita.show', 'simposium-nasional-kecerdasan-buatan-2026'), false);
        $response->assertSee(route('pengumuman.show', 'pembukaan-pendaftaran-mahasiswa-baru-gelombang-i-2027-2028'), false);
    }
}
