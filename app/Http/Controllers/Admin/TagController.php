<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TagRequest;
use App\Models\Tag;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        $tags = Tag::query()
            ->withCount('studentProjects')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.tags.index', [
            'tags' => $tags,
        ]);
    }

    public function create(): View
    {
        return view('admin.tags.create');
    }

    public function store(TagRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = SlugGenerator::unique($data['name'], Tag::class);

        Tag::query()->create($data);

        return redirect()
            ->route('admin.tag.index')
            ->with('status', 'Tag berhasil ditambahkan.');
    }

    public function edit(Tag $tag): View
    {
        return view('admin.tags.edit', [
            'tag' => $tag,
        ]);
    }

    public function update(TagRequest $request, Tag $tag): RedirectResponse
    {
        $tag->update($request->validated());

        return redirect()
            ->route('admin.tag.index')
            ->with('status', 'Tag berhasil diperbarui.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->studentProjects()->detach();
        $tag->delete();

        return redirect()
            ->route('admin.tag.index')
            ->with('status', 'Tag berhasil dihapus.');
    }
}
