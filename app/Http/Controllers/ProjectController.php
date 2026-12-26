<?php

namespace App\Http\Controllers;

use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $activeTag = $request->query('tag');

        if (! is_string($activeTag) || trim($activeTag) === '') {
            $activeTag = null;
        } else {
            $activeTag = Str::lower(trim($activeTag));
            $request->query->set('tag', $activeTag);
        }

        $projects = StudentProject::query()
            ->published()
            ->with('tags')
            ->when($activeTag !== null, function (Builder $query) use ($activeTag): void {
                $query->whereHas('tags', function (Builder $tagQuery) use ($activeTag): void {
                    $tagQuery->where('slug', $activeTag);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.projects.index', [
            'tags' => Tag::query()->orderBy('name')->get(),
            'activeTag' => $activeTag,
            'projects' => $projects,
        ]);
    }

    public function show(string $slug): View
    {
        $project = StudentProject::query()
            ->published()
            ->with('tags')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.projects.show', [
            'project' => $project,
        ]);
    }
}
