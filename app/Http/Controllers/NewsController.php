<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = News::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('public.news.index', [
            'news' => $news,
        ]);
    }

    public function show(string $slug): View
    {
        $news = News::query()
            ->published()
            ->with('user')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.news.show', [
            'news' => $news,
        ]);
    }
}
