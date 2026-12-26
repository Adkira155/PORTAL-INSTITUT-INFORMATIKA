<?php

namespace App\Models;

use Database\Factories\StudentProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'user_id',
    'title',
    'slug',
    'student_name',
    'student_nim',
    'year',
    'description',
    'image_path',
    'repo_url',
    'demo_url',
    'status',
    'published_at',
])]
class StudentProject extends Model
{
    /** @use HasFactory<StudentProjectFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'project_tag');
    }

    /**
     * @param  Builder<StudentProject>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }
}
