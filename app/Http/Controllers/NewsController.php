<?php

namespace App\Http\Controllers;

use App\Data\NewsData;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $filtered = NewsData::published();
        $perPage = 6;
        $total = count($filtered);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $request->integer('page', 1)), $lastPage);
        $items = array_slice($filtered, ($page - 1) * $perPage, $perPage);

        $items = array_map(function (array $news): array {
            $news['display_date'] = Carbon::parse($news['published_at'])->locale('id')->translatedFormat('j F Y');

            return $news;
        }, $items);

        $news = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => [],
            ]
        );

        return view('public.news.index', [
            'news' => $news,
        ]);
    }

    public function show(string $slug): View
    {
        $news = NewsData::findPublishedBySlug($slug);

        abort_if($news === null, 404);

        $news['display_date'] = Carbon::parse($news['published_at'])->locale('id')->translatedFormat('j F Y');

        return view('public.news.show', [
            'news' => $news,
        ]);
    }
}
