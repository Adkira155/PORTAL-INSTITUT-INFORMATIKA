<?php

namespace Database\Seeders;

use App\Models\Tag;
use Database\Seeders\Data\ProjectData;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ProjectData::tags() as $tag) {
            Tag::query()->updateOrCreate(
                ['slug' => $tag['slug']],
                ['name' => $tag['name']]
            );
        }
    }
}
