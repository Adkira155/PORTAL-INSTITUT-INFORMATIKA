@php
    $isEdit = ($facility ?? null) !== null;
    $action = $isEdit ? route('admin.fasilitas.update', $facility) : route('admin.fasilitas.store');
    $currentImage = $isEdit ? $facility->image_path : null;
@endphp

<form
    method="POST"
    action="{{ $action }}"
    enctype="multipart/form-data"
    class="max-w-2xl bg-surface-card border border-outline-subtle rounded-md p-4 sm:p-6 shadow-card flex flex-col gap-5"
    novalidate
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="flex flex-col gap-1.5">
        <label for="name" class="font-label text-label-md text-on-surface">Nama Fasilitas <span class="text-error" aria-hidden="true">*</span></label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="100"
            value="{{ old('name', $facility->name ?? '') }}"
            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
            class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('name') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
        @error('name')
            <p id="name-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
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
            rows="6"
            @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
            class="w-full px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('description') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >{{ old('description', $facility->description ?? '') }}</textarea>
        @error('description')
            <p id="description-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="image" class="font-label text-label-md text-on-surface">Gambar (opsional)</label>
        <input
            id="image"
            name="image"
            type="file"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            @error('image') aria-invalid="true" aria-describedby="image-error" @enderror
            class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md file:mr-3 file:rounded file:border-0 file:bg-primary-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-on-primary-container focus:outline-none focus:ring-2 {{ $errors->has('image') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
        <p class="font-body text-body-sm text-on-surface-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
        @if ($currentImage)
            <figure class="mt-2 flex flex-col gap-1.5">
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($currentImage) }}"
                    alt="Gambar fasilitas {{ $facility->name }}"
                    class="w-full max-w-sm aspect-video object-cover rounded border border-outline-subtle bg-surface-subtle"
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

    <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-outline-subtle">
        <button
            type="submit"
            class="inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            <span class="font-label text-label-lg">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</span>
        </button>
        <a
            href="{{ route('admin.fasilitas.index') }}"
            class="inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded border border-outline bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change font-label text-label-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
        >
            Batal
        </a>
    </div>
</form>
