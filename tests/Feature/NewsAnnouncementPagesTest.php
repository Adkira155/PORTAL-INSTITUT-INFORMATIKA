<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsAnnouncementPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_berita_menampilkan_enam_berita_terbaru_dan_menyembunyikan_draft(): void
    {
        $user = User::factory()->create();
        $this->createNews($user, 7);

        News::factory()->for($user, 'user')->draft()->create([
            'title' => 'Berita Draft Tersembunyi',
            'slug' => 'berita-draft-tersembunyi',
        ]);

        $response = $this->get('/berita');

        $response->assertOk();
        $response->assertSee('Berita Kampus');
        $response->assertSee('Berita Terbit 1');
        $response->assertDontSee('Berita Terbit 7');
        $response->assertDontSee('Berita Draft Tersembunyi');
        $response->assertSee('Menampilkan 1–6 dari 7 berita');
        $response->assertSee('aria-label="Paginasi daftar berita"', false);

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Menampilkan 7–7 dari 7 berita')
            ->assertSee('Berita Terbit 7');
    }

    public function test_detail_berita_menampilkan_judul_tanggal_penulis_dan_isi(): void
    {
        $author = User::factory()->create(['name' => 'Dr. Ratna Permata']);
        $news = News::factory()->for($author, 'user')->create([
            'title' => 'Simposium Nasional Kecerdasan Buatan 2026',
            'slug' => 'simposium-nasional-kecerdasan-buatan-2026',
            'excerpt' => 'Ringkasan simposium nasional kecerdasan buatan.',
            'content' => "Institut Informatika menyelenggarakan Simposium Nasional Kecerdasan Buatan 2026.\n\nParagraf kedua berita simposium.",
            'image_path' => 'images/berita-simposium.png',
            'published_at' => '2026-12-20 10:00:00',
        ]);

        $response = $this->get('/berita/'.$news->slug);

        $response->assertOk();
        $response->assertSee('Simposium Nasional Kecerdasan Buatan 2026');
        $response->assertSee('20 Desember 2026');
        $response->assertSee('Oleh Dr. Ratna Permata');
        $response->assertSee('Institut Informatika menyelenggarakan Simposium Nasional Kecerdasan Buatan 2026.');
        $response->assertSee('Kembali ke Berita');
        $response->assertSee(asset('images/berita-simposium.png'), false);
    }

    public function test_berita_draft_atau_slug_tidak_dikenal_menghasilkan_404(): void
    {
        $user = User::factory()->create();
        News::factory()->for($user, 'user')->draft()->create([
            'slug' => 'berita-draft',
        ]);

        $this->get('/berita/berita-draft')->assertNotFound();
        $this->get('/berita/slug-berita-tidak-ada')->assertNotFound();
    }

    public function test_daftar_pengumuman_menampilkan_sepuluh_pengumuman_terbaru_dan_menyembunyikan_draft(): void
    {
        $user = User::factory()->create();
        $this->createAnnouncements($user, 11);

        Announcement::factory()->for($user, 'user')->draft()->create([
            'title' => 'Pengumuman Draft Tersembunyi',
            'slug' => 'pengumuman-draft-tersembunyi',
        ]);

        $response = $this->get('/pengumuman');

        $response->assertOk();
        $response->assertSee('Pengumuman Kampus');
        $response->assertSee('Pengumuman Terbit 1');
        $response->assertDontSee('Pengumuman Terbit 11');
        $response->assertDontSee('Pengumuman Draft Tersembunyi');
        $response->assertSee('Menampilkan 1–10 dari 11 pengumuman');
        $response->assertSee('aria-label="Paginasi daftar pengumuman"', false);
        $response->assertDontSee('<img', false);

        $this->get('/pengumuman?page=2')
            ->assertOk()
            ->assertSee('Menampilkan 11–11 dari 11 pengumuman')
            ->assertSee('Pengumuman Terbit 11');
    }

    public function test_detail_pengumuman_menampilkan_isi_tanpa_gambar(): void
    {
        $user = User::factory()->create();
        $announcement = Announcement::factory()->for($user, 'user')->create([
            'title' => 'Pembukaan Pendaftaran Mahasiswa Baru Gelombang I Tahun Akademik 2027/2028',
            'slug' => 'pembukaan-pendaftaran-mahasiswa-baru-gelombang-i-2027-2028',
            'content' => "Pendaftaran mahasiswa baru gelombang I tahun akademik 2027/2028 dibuka mulai 24 Desember 2026.\n\nParagraf kedua pengumuman.",
            'published_at' => '2026-12-24 08:00:00',
        ]);

        $response = $this->get('/pengumuman/'.$announcement->slug);

        $response->assertOk();
        $response->assertSee('Pembukaan Pendaftaran Mahasiswa Baru Gelombang I Tahun Akademik 2027/2028');
        $response->assertSee('24 Desember 2026');
        $response->assertSee('Pendaftaran mahasiswa baru gelombang I tahun akademik 2027/2028 dibuka mulai 24 Desember 2026.');
        $response->assertSee('Kembali ke Pengumuman');
        $response->assertDontSee('<img', false);
    }

    public function test_pengumuman_draft_atau_slug_tidak_dikenal_menghasilkan_404(): void
    {
        $user = User::factory()->create();
        Announcement::factory()->for($user, 'user')->draft()->create([
            'slug' => 'pengumuman-draft',
        ]);

        $this->get('/pengumuman/pengumuman-draft')->assertNotFound();
        $this->get('/pengumuman/slug-pengumuman-tidak-ada')->assertNotFound();
    }

    private function createNews(User $user, int $count): void
    {
        foreach (range(0, $count - 1) as $index) {
            News::factory()->for($user, 'user')->create([
                'title' => 'Berita Terbit '.($index + 1),
                'slug' => 'berita-terbit-'.($index + 1),
                'published_at' => now()->subDays($index),
            ]);
        }
    }

    private function createAnnouncements(User $user, int $count): void
    {
        foreach (range(0, $count - 1) as $index) {
            Announcement::factory()->for($user, 'user')->create([
                'title' => 'Pengumuman Terbit '.($index + 1),
                'slug' => 'pengumuman-terbit-'.($index + 1),
                'published_at' => now()->subDays($index),
            ]);
        }
    }
}
