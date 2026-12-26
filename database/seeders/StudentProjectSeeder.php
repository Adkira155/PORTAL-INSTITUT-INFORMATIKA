<?php

namespace Database\Seeders;

use App\Models\StudentProject;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\Data\ProjectData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class StudentProjectSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('role', 'admin')->orderBy('id')->firstOrFail();
        $tagIdsBySlug = Tag::query()->pluck('id', 'slug');

        foreach (ProjectData::all() as $item) {
            $project = StudentProject::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $author->id,
                    'title' => $item['title'],
                    'student_name' => $item['student_name'],
                    'student_nim' => $item['student_nim'],
                    'year' => $item['year'],
                    'description' => $item['description'],
                    'image_path' => $item['image_path'] ?? null,
                    'repo_url' => $item['repo_url'] ?? null,
                    'demo_url' => $item['demo_url'] ?? null,
                    'status' => $item['status'],
                    'published_at' => Carbon::parse($item['published_at']),
                ]
            );

            $tagIds = collect($item['tags'])
                ->pluck('slug')
                ->map(fn (string $slug) => $tagIdsBySlug[$slug] ?? null)
                ->filter()
                ->values()
                ->all();

            $project->tags()->sync($tagIds);
        }
    }
}
