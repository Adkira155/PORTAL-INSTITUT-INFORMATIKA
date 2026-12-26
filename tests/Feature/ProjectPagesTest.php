<?php

namespace Tests\Feature;

use App\Models\StudentProject;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProjectPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_galeri_menampilkan_sembilan_proyek_terbaru_dan_menyembunyikan_draft(): void
    {
        $user = User::factory()->create();
        $this->createProjects($user, 10);

        StudentProject::factory()->for($user, 'user')->draft()->create([
            'title' => 'Proyek Draft Tersembunyi',
            'slug' => 'proyek-draft-tersembunyi',
        ]);

        $response = $this->get('/proyek');

        $response->assertOk();
        $response->assertSee('Galeri Proyek Mahasiswa');
        $response->assertSee('Proyek Terbit 1');
        $response->assertDontSee('Proyek Terbit 10');
        $response->assertDontSee('Proyek Draft Tersembunyi');
        $response->assertSee('Menampilkan 1–9 dari 10 proyek');

        $this->get('/proyek?page=2')
            ->assertOk()
            ->assertSee('Menampilkan 10–10 dari 10 proyek')
            ->assertSee('Proyek Terbit 10');
    }

    public function test_filter_tag_menyaring_proyek_dan_mempertahankan_tag_di_paginasi(): void
    {
        $user = User::factory()->create();
        $web = Tag::factory()->create(['name' => 'Web', 'slug' => 'web']);

        foreach (range(0, 10) as $index) {
            $project = StudentProject::factory()->for($user, 'user')->create([
                'title' => 'Proyek Web '.($index + 1),
                'slug' => 'proyek-web-'.($index + 1),
                'published_at' => now()->subDays($index),
            ]);
            $project->tags()->attach($web);
        }

        StudentProject::factory()->for($user, 'user')->create([
            'title' => 'Proyek Tanpa Tag Web',
            'slug' => 'proyek-tanpa-tag-web',
        ]);

        $draft = StudentProject::factory()->for($user, 'user')->draft()->create([
            'title' => 'Proyek Web Draft',
            'slug' => 'proyek-web-draft',
        ]);
        $draft->tags()->attach($web);

        $response = $this->get('/proyek?tag=WEB');

        $response->assertOk();
        $response->assertSee('Proyek Web 1');
        $response->assertDontSee('Proyek Web 10');
        $response->assertDontSee('Proyek Tanpa Tag Web');
        $response->assertDontSee('Proyek Web Draft');
        $response->assertSee('Menampilkan 1–9 dari 11 proyek');
        $response->assertSee('aria-current="page"', false);
        $response->assertSee('tag=web', false);
        $response->assertDontSee('tag=WEB', false);
        $response->assertSee('page=2', false);

        $this->get('/proyek?tag=WEB&page=2')
            ->assertOk()
            ->assertSee('Menampilkan 10–11 dari 11 proyek')
            ->assertSee('Proyek Web 10')
            ->assertSee('Proyek Web 11')
            ->assertSee('tag=web', false)
            ->assertDontSee('tag=WEB', false)
            ->assertSee('page=1', false);
    }

    public function test_tag_tanpa_proyek_terbit_menampilkan_keadaan_kosong(): void
    {
        $user = User::factory()->create();
        $game = Tag::factory()->create(['name' => 'Game', 'slug' => 'game']);

        $draft = StudentProject::factory()->for($user, 'user')->draft()->create([
            'title' => 'Proyek Game Draft',
            'slug' => 'proyek-game-draft',
        ]);
        $draft->tags()->attach($game);

        $response = $this->get('/proyek?tag=game');

        $response->assertOk();
        $response->assertSee('Belum ada proyek dengan tag ini');
        $response->assertSee('Tampilkan Semua Proyek');
        $response->assertDontSee('id="project-grid"', false);
        $response->assertDontSee('Proyek Game Draft');
    }

    public function test_detail_proyek_menampilkan_data_lengkap(): void
    {
        $user = User::factory()->create();
        $tags = Tag::factory()->count(2)->create();
        $project = StudentProject::factory()->for($user, 'user')->create([
            'title' => 'Pemantauan Lalu Lintas Cerdas',
            'slug' => 'pemantauan-lalu-lintas-cerdas',
            'student_name' => 'Raka Pratama',
            'student_nim' => '2201020048',
            'year' => 2026,
            'description' => "Paragraf pertama proyek.\n\nParagraf kedua proyek.",
            'image_path' => 'images/proyek-lalu-lintas.png',
            'repo_url' => 'https://github.com/contoh/pemantauan-lalu-lintas-cerdas',
            'demo_url' => 'https://demo.contoh.test/pemantauan-lalu-lintas-cerdas',
        ]);
        $project->tags()->attach($tags);

        $response = $this->get('/proyek/pemantauan-lalu-lintas-cerdas');

        $response->assertOk();
        $response->assertSee('Pemantauan Lalu Lintas Cerdas');
        $response->assertSee('Raka Pratama');
        $response->assertSee('2201020048');
        $response->assertSee('2026');
        $response->assertSee('Paragraf pertama proyek.');
        $response->assertSee('Buka Demo');
        $response->assertSee('Lihat Repositori');
        $response->assertSee('https://github.com/contoh/pemantauan-lalu-lintas-cerdas', false);
        $response->assertSee(asset('images/proyek-lalu-lintas.png'), false);

        foreach ($tags as $tag) {
            $response->assertSee($tag->name);
        }
    }

    public function test_proyek_draft_atau_slug_tidak_dikenal_menghasilkan_404(): void
    {
        $user = User::factory()->create();
        StudentProject::factory()->for($user, 'user')->draft()->create([
            'slug' => 'proyek-draft',
        ]);

        $this->get('/proyek/proyek-draft')->assertNotFound();
        $this->get('/proyek/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_galeri_tidak_menjalankan_query_tag_berulang_untuk_setiap_proyek(): void
    {
        $user = User::factory()->create();
        $tag = Tag::factory()->create();
        $first = StudentProject::factory()->for($user, 'user')->create();
        $first->tags()->attach($tag);

        $queriesWithOneProject = $this->countGalleryQueries();

        $moreProjects = StudentProject::factory()->count(8)->for($user, 'user')->create();
        foreach ($moreProjects as $project) {
            $project->tags()->attach($tag);
        }

        $queriesWithNineProjects = $this->countGalleryQueries();

        $this->assertSame($queriesWithOneProject, $queriesWithNineProjects);
    }

    private function createProjects(User $user, int $count): void
    {
        foreach (range(0, $count - 1) as $index) {
            StudentProject::factory()->for($user, 'user')->create([
                'title' => 'Proyek Terbit '.($index + 1),
                'slug' => 'proyek-terbit-'.($index + 1),
                'published_at' => now()->subDays($index),
            ]);
        }
    }

    private function countGalleryQueries(): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->get('/proyek')->assertOk();

        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $count;
    }
}
