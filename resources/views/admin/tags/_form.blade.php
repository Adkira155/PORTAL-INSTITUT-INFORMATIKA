@php
    $isEdit = ($tag ?? null) !== null;
    $action = $isEdit ? route('admin.tag.update', $tag) : route('admin.tag.store');
@endphp

<form
    method="POST"
    action="{{ $action }}"
    class="max-w-2xl bg-surface-card border border-outline-subtle rounded-md p-4 sm:p-6 shadow-card flex flex-col gap-5"
    novalidate
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="flex flex-col gap-1.5">
        <label for="name" class="font-label text-label-md text-on-surface">Nama Tag <span class="text-error" aria-hidden="true">*</span></label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="30"
            value="{{ old('name', $tag->name ?? '') }}"
            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
            class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('name') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
        @if ($isEdit)
            <p class="font-body text-body-sm text-on-surface-muted">Slug saat ini: <span class="font-label text-label-md">{{ $tag->slug }}</span></p>
        @endif
        @error('name')
            <p id="name-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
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
            <span class="font-label text-label-lg">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Tag' }}</span>
        </button>
        <a
            href="{{ route('admin.tag.index') }}"
            class="inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded border border-outline bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change font-label text-label-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
        >
            Batal
        </a>
    </div>
</form>
