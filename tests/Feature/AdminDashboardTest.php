<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\StudentProject;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_menampilkan_jumlah_asli_semua_status_dan_proyek_terbaru(): void
    {
        $editor = User::factory()->editor()->create();
        $tags = Tag::factory()->count(3)->create();
        $defaultTag = $tags->first();

        foreach (range(1, 6) as $number) {
            $project = StudentProject::factory()->for($editor, 'user')->create([
                'title' => 'Proyek Dashboard '.$number,
                'slug' => 'proyek-dashboard-'.$number,
                'status' => $number === 6 ? 'draft' : 'published',
                'published_at' => $number === 6 ? null : now(),
            ]);
            $project->tags()->attach($defaultTag);
        }

        News::factory()->for($editor, 'user')->count(2)->create();
        News::factory()->for($editor, 'user')->draft()->create();
        Announcement::factory()->for($editor, 'user')->count(3)->create();
        Announcement::factory()->for($editor, 'user')->draft()->create();

        $response = $this->actingAs($editor)->get('/admin');

        $response->assertOk();
        $response->assertViewHas('stats', function (array $stats): bool {
            $counts = collect($stats)->pluck('value', 'label')->all();

            return $counts === [
                'Proyek' => 6,
                'Berita' => 3,
                'Pengumuman' => 4,
                'Tag' => 3,
            ];
        });
        $response->assertViewHas('latestProjects', function ($projects) use ($defaultTag): bool {
            $first = $projects->first();

            return $projects->count() === 5
                && $first instanceof StudentProject
                && $first->title === 'Proyek Dashboard 6'
                && $first->status === 'draft'
                && $first->relationLoaded('tags')
                && $first->tags->first()?->is($defaultTag) === true;
        });
        $response->assertSee('Proyek Dashboard 6');
        $response->assertSee('Draft');
        $response->assertSee($defaultTag->name);
        $response->assertSee(route('admin.proyek.create'), false);
        $response->assertSee(route('admin.proyek.edit', StudentProject::query()->where('slug', 'proyek-dashboard-6')->firstOrFail()), false);
    }
}
