<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::query()
            ->orderBy('name')
            ->paginate(10);

        return view('admin.facilities.index', [
            'facilities' => $facilities,
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('facilities', config('filesystems.default'));
        }

        Facility::query()->create($data);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', [
            'facility' => $facility,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $oldImagePath = $facility->image_path;
        $hasNewImage = $request->hasFile('image');

        if ($hasNewImage) {
            $data['image_path'] = $request->file('image')->store('facilities', config('filesystems.default'));
        }

        $facility->update($data);

        if ($hasNewImage && $oldImagePath) {
            Storage::disk(config('filesystems.default'))->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $imagePath = $facility->image_path;

        $facility->delete();

        if ($imagePath) {
            Storage::disk(config('filesystems.default'))->delete($imagePath);
        }

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}
