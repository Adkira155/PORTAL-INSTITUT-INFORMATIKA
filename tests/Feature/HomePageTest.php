<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteProfile;
use App\Models\StudentProject;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_data_database_dan_konten_terbaru_saja(): void
    {
        $user = User::factory()->create();

        SiteProfile::factory()->create([
            'hero_title' => 'Institut Informatika Uji',
            'hero_tagline' => 'Tagline hero dari database',
            'welcome_name' => 'Dr. Uji Sambutan',
            'welcome_message' => 'Pesan sambutan dari database',
            'vision' => 'Visi institut dari database',
            'mission' => "Misi pertama dari database\nMisi kedua dari database",
        ]);

        StudyProgram::factory()->create([
            'name' => 'Program Studi Uji',
            'level' => 'S1',
            'description' => 'Deskripsi program studi dari database',
        ]);

        Facility::factory()->create([
            'name' => 'Fasilitas Uji',
            'description' => 'Deskripsi fasilitas dari database',
            'image_path' => 'images/fasilitas-lab-ai.png',
        ]);

        foreach (range(0, 6) as $index) {
            StudentProject::factory()->for($user, 'user')->create([
                'title' => 'Proyek Beranda '.($index + 1),
                'slug' => 'proyek-beranda-'.($index + 1),
                'published_at' => now()->subDays($index),
            ]);
        }
        StudentProject::factory()->for($user, 'user')->draft()->create([
            'title' => 'Proyek Draft Beranda',
            'slug' => 'proyek-draft-beranda',
        ]);

        foreach (range(0, 3) as $index) {
            News::factory()->for($user, 'user')->create([
                'title' => 'Berita Beranda '.($index + 1),
                'slug' => 'berita-beranda-'.($index + 1),
                'published_at' => now()->subDays($index),
            ]);
        }
        News::factory()->for($user, 'user')->draft()->create([
            'title' => 'Berita Draft Beranda',
            'slug' => 'berita-draft-beranda',
        ]);

        foreach (range(0, 3) as $index) {
            Announcement::factory()->for($user, 'user')->create([
                'title' => 'Pengumuman Beranda '.($index + 1),
                'slug' => 'pengumuman-beranda-'.($index + 1),
                'published_at' => now()->subDays($index),
            ]);
        }
        Announcement::factory()->for($user, 'user')->draft()->create([
            'title' => 'Pengumuman Draft Beranda',
            'slug' => 'pengumuman-draft-beranda',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Institut Informatika Uji');
        $response->assertSee('Tagline hero dari database');
        $response->assertSee('Dr. Uji Sambutan');
        $response->assertSee('Pesan sambutan dari database');
        $response->assertSee('Visi institut dari database');
        $response->assertSee('Misi pertama dari database');
        $response->assertSee('Misi kedua dari database');
        $response->assertSee('Program Studi Uji');
        $response->assertSee('Deskripsi program studi dari database');
        $response->assertSee('Fasilitas Uji');
        $response->assertSee('Deskripsi fasilitas dari database');

        $response->assertSee('Proyek Beranda 1');
        $response->assertSee('Proyek Beranda 6');
        $response->assertDontSee('Proyek Beranda 7');
        $response->assertDontSee('Proyek Draft Beranda');
        $response->assertSee('Berita Beranda 1');
        $response->assertSee('Berita Beranda 3');
        $response->assertDontSee('Berita Beranda 4');
        $response->assertDontSee('Berita Draft Beranda');
        $response->assertSee('Pengumuman Beranda 1');
        $response->assertSee('Pengumuman Beranda 3');
        $response->assertDontSee('Pengumuman Beranda 4');
        $response->assertDontSee('Pengumuman Draft Beranda');
    }
}
