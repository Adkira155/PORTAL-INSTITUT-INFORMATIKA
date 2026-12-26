<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = News::query()
            ->with('user')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.news.index', [
            'news' => $news,
        ]);
    }

    public function create(): View
    {
        return view('admin.news.create');
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $data['user_id'] = $request->user()->getKey();
        $data['slug'] = SlugGenerator::unique($data['title'], News::class);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('news', config('filesystems.default'));
        }

        News::query()->create($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', [
            'news' => $news,
        ]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $data['published_at'] = $data['status'] === 'published'
            ? ($news->published_at ?? now())
            : null;

        $oldImagePath = $news->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('news', config('filesystems.default'));
        }

        $news->update($data);

        if ($request->hasFile('image') && $oldImagePath) {
            Storage::disk(config('filesystems.default'))->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.berita.index')
            ->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $imagePath = $news->image_path;

        $news->delete();

        if ($imagePath) {
            Storage::disk(config('filesystems.default'))->delete($imagePath);
        }

        return redirect()
            ->route('admin.berita.index')
            ->with('status', 'Berita berhasil dihapus.');
    }
}
