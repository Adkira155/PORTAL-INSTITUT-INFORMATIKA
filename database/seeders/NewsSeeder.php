<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Database\Seeders\Data\NewsData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('role', 'admin')->orderBy('id')->firstOrFail();

        foreach (NewsData::all() as $item) {
            News::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $author->id,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'image_path' => $item['image_path'] ?? null,
                    'status' => $item['status'],
                    'published_at' => Carbon::parse($item['published_at']),
                ]
            );
        }
    }
}
