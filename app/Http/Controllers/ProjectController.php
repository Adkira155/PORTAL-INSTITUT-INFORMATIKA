<?php

namespace App\Http\Controllers;

use App\Data\ProjectData;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $activeTag = $request->query('tag');

        if (! is_string($activeTag) || $activeTag === '') {
            $activeTag = null;
        }

        $filtered = ProjectData::filterByTag($activeTag);
        $perPage = 9;
        $total = count($filtered);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $request->integer('page', 1)), $lastPage);

        $projects = new LengthAwarePaginator(
            array_slice($filtered, ($page - 1) * $perPage, $perPage),
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $activeTag !== null ? ['tag' => $activeTag] : [],
            ]
        );

        return view('public.projects.index', [
            'tags' => ProjectData::tags(),
            'activeTag' => $activeTag,
            'projects' => $projects,
        ]);
    }

    public function show(string $slug): View
    {
        $project = ProjectData::findPublishedBySlug($slug);

        abort_if($project === null, 404);

        return view('public.projects.show', [
            'project' => $project,
        ]);
    }
}
