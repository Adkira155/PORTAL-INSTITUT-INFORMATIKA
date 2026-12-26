<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteProfile;
use App\Models\StudentProject;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $siteProfile = SiteProfile::query()->first() ?? new SiteProfile;
        $studyPrograms = StudyProgram::query()->orderBy('id')->get();
        $facilities = Facility::query()->orderBy('id')->get();
        $projects = StudentProject::query()
            ->published()
            ->with('tags')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();
        $news = News::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();
        $announcements = Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('public.home', [
            'siteProfile' => $siteProfile,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
            'projects' => $projects,
            'news' => $news,
            'announcements' => $announcements,
        ]);
    }
}
