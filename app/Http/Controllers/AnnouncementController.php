<?php

namespace App\Http\Controllers;

use App\Data\AnnouncementData;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $filtered = AnnouncementData::published();
        $perPage = 10;
        $total = count($filtered);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $request->integer('page', 1)), $lastPage);
        $items = array_slice($filtered, ($page - 1) * $perPage, $perPage);

        $items = array_map(function (array $announcement): array {
            $announcement['display_date'] = Carbon::parse($announcement['published_at'])->locale('id')->translatedFormat('j F Y');
            $announcement['summary'] = Str::limit(str_replace(["\r\n", "\r", "\n"], ' ', $announcement['content']), 160);

            return $announcement;
        }, $items);

        $announcements = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => [],
            ]
        );

        return view('public.announcements.index', [
            'announcements' => $announcements,
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = AnnouncementData::findPublishedBySlug($slug);

        abort_if($announcement === null, 404);

        $announcement['display_date'] = Carbon::parse($announcement['published_at'])->locale('id')->translatedFormat('j F Y');

        return view('public.announcements.show', [
            'announcement' => $announcement,
        ]);
    }
}
