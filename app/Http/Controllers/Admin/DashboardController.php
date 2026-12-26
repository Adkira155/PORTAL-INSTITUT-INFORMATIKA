<?php

namespace App\Http\Controllers\Admin;

use App\Data\AnnouncementData;
use App\Data\NewsData;
use App\Data\ProjectData;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $projects = ProjectData::published();
        $news = NewsData::published();
        $announcements = AnnouncementData::published();
        $tags = ProjectData::tags();

        $latestProjects = array_map(function (array $project): array {
            return [
                'title' => $project['title'],
                'student_name' => $project['student_name'],
                'tag' => $project['tags'][0]['name'] ?? '-',
                'status_label' => $project['status'] === 'published' ? 'Terbit' : 'Draft',
                'status' => $project['status'],
            ];
        }, array_slice($projects, 0, 5));

        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Proyek', 'value' => count($projects)],
                ['label' => 'Berita', 'value' => count($news)],
                ['label' => 'Pengumuman', 'value' => count($announcements)],
                ['label' => 'Tag', 'value' => count($tags)],
            ],
            'latestProjects' => $latestProjects,
        ]);
    }
}
