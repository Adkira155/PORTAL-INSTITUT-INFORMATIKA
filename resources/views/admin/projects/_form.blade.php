@php
    $isEdit = ($project ?? null) !== null;
    $action = $isEdit ? route('admin.proyek.update', $project) : route('admin.proyek.store');
    $defaultTagIds = $isEdit ? $project->tags->pluck('id')->all() : [];
    $selectedTagIds = array_map('intval', (array) old('tags', $defaultTagIds));
    $currentImage = $isEdit ? $project->image_path : null;
@endphp

<form
    method="POST"
    action="{{ $action }}"
    enctype="multipart/form-data"
    class="bg-surface-card border border-outline-subtle rounded-md p-4 sm:p-6 shadow-card flex flex-col gap-5"
    novalidate
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="flex flex-col gap-1.5">
        <label for="title" class="font-label text-label-md text-on-surface">Judul <span class="text-error" aria-hidden="true">*</span></label>
        <input
            id="title"
            name="title"
            type="text"
            maxlength="150"
            value="{{ old('title', $project->title ?? '') }}"
            @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
            class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('title') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
        @error('title')
            <p id="title-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="flex flex-col gap-1.5">
            <label for="student_name" class="font-label text-label-md text-on-surface">Nama Mahasiswa <span class="text-error" aria-hidden="true">*</span></label>
            <input
                id="student_name"
                name="student_name"
                type="text"
                maxlength="100"
                value="{{ old('student_name', $project->student_name ?? '') }}"
                @error('student_name') aria-invalid="true" aria-describedby="student_name-error" @enderror
                class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('student_name') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
            >
            @error('student_name')
                <p id="student_name-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                    <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="student_nim" class="font-label text-label-md text-on-surface">NIM <span class="text-error" aria-hidden="true">*</span></label>
            <input
                id="student_nim"
                name="student_nim"
                type="text"
                maxlength="20"
                value="{{ old('student_nim', $project->student_nim ?? '') }}"
                @error('student_nim') aria-invalid="true" aria-describedby="student_nim-error" @enderror
                class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('student_nim') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
            >
            <p class="font-body text-body-sm text-on-surface-muted">Huruf, angka, titik, dan strip. Maksimal 20 karakter.</p>
            @error('student_nim')
                <p id="student_nim-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                    <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>
    </div>

    <div class="flex flex-col gap-1.5 max-w-[220px]">
        <label for="year" class="font-label text-label-md text-on-surface">Tahun <span class="text-error" aria-hidden="true">*</span></label>
        <input
            id="year"
            name="year"
            type="number"
            min="2000"
            max="{{ now()->year }}"
            value="{{ old('year', $project->year ?? now()->year) }}"
            @error('year') aria-invalid="true" aria-describedby="year-error" @enderror
            class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md tabular-nums focus:outline-none focus:ring-2 {{ $errors->has('year') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
        @error('year')
            <p id="year-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="description" class="font-label text-label-md text-on-surface">Deskripsi <span class="text-error" aria-hidden="true">*</span></label>
        <textarea
            id="description"
            name="description"
            rows="8"
            @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
            class="w-full px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('description') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >{{ old('description', $project->description ?? '') }}</textarea>
        <p class="font-body text-body-sm text-on-surface-muted">Minimal 20 karakter. Pisahkan paragraf dengan baris baru.</p>
        @error('description')
            <p id="description-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="image" class="font-label text-label-md text-on-surface">Gambar @if (! $isEdit)<span class="text-error" aria-hidden="true">*</span>@endif</label>
        <input
            id="image"
            name="image"
            type="file"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            @error('image') aria-invalid="true" aria-describedby="image-error" @enderror
            class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md file:mr-3 file:rounded file:border-0 file:bg-primary-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-on-primary-container focus:outline-none focus:ring-2 {{ $errors->has('image') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
        <p class="font-body text-body-sm text-on-surface-muted">
            {{ $isEdit ? 'Kosongkan jika tidak ingin mengganti gambar.' : 'Wajib diunggah.' }}
            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
        </p>
        @if ($currentImage)
            <figure class="mt-2 flex flex-col gap-1.5">
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($currentImage) }}"
                    alt="Gambar proyek {{ $project->title }}"
                    class="w-full max-w-md aspect-video object-cover rounded border border-outline-subtle bg-surface-subtle"
                >
                <figcaption class="font-body text-body-sm text-on-surface-muted">Gambar saat ini. Unggah gambar baru untuk menggantinya.</figcaption>
            </figure>
        @endif
        @error('image')
            <p id="image-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="flex flex-col gap-1.5">
            <label for="repo_url" class="font-label text-label-md text-on-surface">URL Repositori (opsional)</label>
            <input
                id="repo_url"
                name="repo_url"
                type="url"
                maxlength="255"
                placeholder="https://github.com/..."
                value="{{ old('repo_url', $project->repo_url ?? '') }}"
                @error('repo_url') aria-invalid="true" aria-describedby="repo_url-error" @enderror
                class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('repo_url') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
            >
            @error('repo_url')
                <p id="repo_url-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                    <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="demo_url" class="font-label text-label-md text-on-surface">URL Demo (opsional)</label>
            <input
                id="demo_url"
                name="demo_url"
                type="url"
                maxlength="255"
                placeholder="https://demo.example.com/..."
                value="{{ old('demo_url', $project->demo_url ?? '') }}"
                @error('demo_url') aria-invalid="true" aria-describedby="demo_url-error" @enderror
                class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('demo_url') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
            >
            @error('demo_url')
                <p id="demo_url-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                    <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>
    </div>

    <fieldset class="flex flex-col gap-2" @if ($errors->has('tags') || $errors->has('tags.*')) aria-describedby="tags-error" @endif>
        <legend class="font-label text-label-md text-on-surface">Tag <span class="text-error" aria-hidden="true">*</span></legend>
        <p class="font-body text-body-sm text-on-surface-muted">Pilih 1 sampai 5 tag.</p>

        @if ($tags->isEmpty())
            <p class="font-body text-body-md text-on-surface-muted">
                Belum ada tag.
                <a href="{{ route('admin.tag.create') }}" class="text-primary underline hover:text-primary-hover">Tambahkan tag terlebih dahulu</a>.
            </p>
        @else
            <div class="flex flex-wrap gap-2">
                @foreach ($tags as $tagOption)
                    @php($tagChecked = in_array($tagOption->id, $selectedTagIds, true))
                    <label
                        for="tag-{{ $tagOption->id }}"
                        class="inline-flex items-center gap-2 min-h-touch-min px-3.5 py-2 rounded border cursor-pointer transition-colors duration-state-change {{ $tagChecked ? 'border-primary bg-primary-container text-on-primary-container' : 'border-outline bg-surface-card text-on-surface hover:border-primary hover:text-primary' }}"
                    >
                        <input
                            id="tag-{{ $tagOption->id }}"
                            name="tags[]"
                            type="checkbox"
                            value="{{ $tagOption->id }}"
                            @checked($tagChecked)
                            class="h-4 w-4 rounded border-outline text-primary focus:ring-primary"
                        >
                        <span class="font-label text-label-md">{{ $tagOption->name }}</span>
                    </label>
                @endforeach
            </div>
        @endif

        @if ($errors->has('tags') || $errors->has('tags.*'))
            <p id="tags-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                <span>{{ $errors->first('tags') ?: $errors->first('tags.*') }}</span>
            </p>
        @endif
    </fieldset>

    <div class="flex flex-col gap-1.5 max-w-[240px]">
        <label for="status" class="font-label text-label-md text-on-surface">Status <span class="text-error" aria-hidden="true">*</span></label>
        <select
            id="status"
            name="status"
            @error('status') aria-invalid="true" aria-describedby="status-error" @enderror
            class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('status') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
            <option value="draft" @selected(old('status', $project->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $project->status ?? 'draft') === 'published')>Terbit</option>
        </select>
        @error('status')
            <p id="status-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-outline-subtle">
        <button
            type="submit"
            class="inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            <span class="font-label text-label-lg">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Proyek' }}</span>
        </button>
        <a
            href="{{ route('admin.proyek.index') }}"
            class="inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded border border-outline bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change font-label text-label-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
        >
            Batal
        </a>
    </div>
</form>
