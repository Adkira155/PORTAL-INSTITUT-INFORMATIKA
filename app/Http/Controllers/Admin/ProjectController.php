<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentProjectRequest;
use App\Models\StudentProject;
use App\Models\Tag;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = StudentProject::query()
            ->with(['tags', 'user'])
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.projects.index', [
            'projects' => $projects,
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.create', [
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StudentProjectRequest $request): RedirectResponse
    {
        $tagIds = array_map('intval', $request->validated('tags'));
        $data = $request->validated();
        unset($data['image'], $data['tags']);

        $data['year'] = (int) $data['year'];

        $imagePath = $request->file('image')->store('projects', config('filesystems.default'));

        try {
            DB::transaction(function () use ($request, $data, $tagIds, $imagePath): void {
                $data['user_id'] = $request->user()->getKey();
                $data['slug'] = SlugGenerator::unique($data['title'], StudentProject::class);
                $data['image_path'] = $imagePath;
                $data['published_at'] = $data['status'] === 'published' ? now() : null;

                $project = StudentProject::query()->create($data);
                $project->tags()->sync($tagIds);
            });
        } catch (Throwable $exception) {
            Storage::disk(config('filesystems.default'))->delete($imagePath);

            throw $exception;
        }

        return redirect()
            ->route('admin.proyek.index')
            ->with('status', 'Proyek berhasil ditambahkan.');
    }

    public function edit(StudentProject $project): View
    {
        $project->load('tags');

        return view('admin.projects.edit', [
            'project' => $project,
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function update(StudentProjectRequest $request, StudentProject $project): RedirectResponse
    {
        $tagIds = array_map('intval', $request->validated('tags'));
        $data = $request->validated();
        unset($data['image'], $data['tags']);

        $data['year'] = (int) $data['year'];
        $data['published_at'] = $data['status'] === 'published'
            ? ($project->published_at ?? now())
            : null;

        $oldImagePath = $project->image_path;
        $hasNewImage = $request->hasFile('image');

        if ($hasNewImage) {
            $data['image_path'] = $request->file('image')->store('projects', config('filesystems.default'));
        }

        DB::transaction(function () use ($project, $data, $tagIds): void {
            $project->update($data);
            $project->tags()->sync($tagIds);
        });

        if ($hasNewImage && $oldImagePath) {
            Storage::disk(config('filesystems.default'))->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.proyek.index')
            ->with('status', 'Proyek berhasil diperbarui.');
    }

    public function destroy(StudentProject $project): RedirectResponse
    {
        $imagePath = $project->image_path;

        DB::transaction(function () use ($project): void {
            $project->tags()->detach();
            $project->delete();
        });

        if ($imagePath) {
            Storage::disk(config('filesystems.default'))->delete($imagePath);
        }

        return redirect()
            ->route('admin.proyek.index')
            ->with('status', 'Proyek berhasil dihapus.');
    }
}
