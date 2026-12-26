@php
    $isEdit = ($announcement ?? null) !== null;
    $action = $isEdit ? route('admin.pengumuman.update', $announcement) : route('admin.pengumuman.store');
@endphp

<form
    method="POST"
    action="{{ $action }}"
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
            value="{{ old('title', $announcement->title ?? '') }}"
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

    <div class="flex flex-col gap-1.5">
        <label for="content" class="font-label text-label-md text-on-surface">Isi Pengumuman <span class="text-error" aria-hidden="true">*</span></label>
        <textarea
            id="content"
            name="content"
            rows="10"
            @error('content') aria-invalid="true" aria-describedby="content-error" @enderror
            class="w-full px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('content') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >{{ old('content', $announcement->content ?? '') }}</textarea>
        <p class="font-body text-body-sm text-on-surface-muted">Minimal 20 karakter. Pisahkan paragraf dengan baris baru.</p>
        @error('content')
            <p id="content-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="status" class="font-label text-label-md text-on-surface">Status <span class="text-error" aria-hidden="true">*</span></label>
        <select
            id="status"
            name="status"
            @error('status') aria-invalid="true" aria-describedby="status-error" @enderror
            class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('status') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
            <option value="draft" @selected(old('status', $announcement->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $announcement->status ?? 'draft') === 'published')>Terbit</option>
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
            <span class="font-label text-label-lg">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</span>
        </button>
        <a
            href="{{ route('admin.pengumuman.index') }}"
            class="inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded border border-outline bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change font-label text-label-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
        >
            Batal
        </a>
    </div>
</form>
