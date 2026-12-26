<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\News;
use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $latestProjects = StudentProject::query()
            ->with('tags')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Proyek', 'value' => StudentProject::query()->count()],
                ['label' => 'Berita', 'value' => News::query()->count()],
                ['label' => 'Pengumuman', 'value' => Announcement::query()->count()],
                ['label' => 'Tag', 'value' => Tag::query()->count()],
            ],
            'latestProjects' => $latestProjects,
        ]);
    }
}
