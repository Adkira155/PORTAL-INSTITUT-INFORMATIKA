<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProjectPagesTest extends TestCase
{
    public function test_galeri_menampilkan_sembilan_proyek_pertama(): void
    {
        $response = $this->get('/proyek');

        $response->assertOk();
        $response->assertSee('Galeri Proyek Mahasiswa');
        $response->assertSee('Pemantauan Lalu Lintas Cerdas');
        $response->assertSee('Menampilkan 1–9 dari 24 proyek');
    }

    public function test_filter_tag_menyaring_proyek_dan_menandai_chip_aktif(): void
    {
        $response = $this->get('/proyek?tag=mobile');

        $response->assertOk();
        $response->assertSee('Aplikasi Bus Kampus Terpadu');
        $response->assertDontSee('Sistem Penjadwalan Kuliah Otomatis');
        $response->assertSee('aria-current="page"', false);
        $response->assertSee('Menampilkan 1–8 dari 8 proyek');
    }

    public function test_tag_game_menampilkan_keadaan_kosong(): void
    {
        $response = $this->get('/proyek?tag=game');

        $response->assertOk();
        $response->assertSee('Belum ada proyek dengan tag ini');
        $response->assertSee('Tampilkan Semua Proyek');
        $response->assertDontSee('id="project-grid"', false);
    }

    public function test_paginasi_mempertahankan_filter_tag(): void
    {
        $response = $this->get('/proyek?tag=web&page=2');

        $response->assertOk();
        $response->assertSee('Menampilkan 10–11 dari 11 proyek');
        $response->assertSee('tag=web', false);
        $response->assertSee('page=1', false);
    }

    public function test_detail_proyek_menampilkan_data_lengkap(): void
    {
        $response = $this->get('/proyek/pemantauan-lalu-lintas-cerdas');

        $response->assertOk();
        $response->assertSee('Pemantauan Lalu Lintas Cerdas Berbasis Visi Komputer');
        $response->assertSee('Raka Pratama');
        $response->assertSee('2201020048');
        $response->assertSee('Buka Demo');
        $response->assertSee('Lihat Repositori');
    }

    public function test_slug_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/proyek/slug-yang-tidak-ada')->assertNotFound();
    }
}
