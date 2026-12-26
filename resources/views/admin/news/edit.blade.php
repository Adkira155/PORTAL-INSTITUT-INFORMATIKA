@extends('layouts.admin')

@section('title', 'Ubah Berita — Institut Informatika')

@section('content')
    <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 flex flex-col gap-6">
        <div class="flex flex-col gap-2">
            <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-2 min-h-touch-min px-3 py-2 -ml-3 self-start rounded text-primary hover:bg-primary-container transition-colors duration-state-change font-label text-label-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Berita</span>
            </a>
            <h1 class="font-headline text-headline-md md:text-headline-lg text-on-surface">Ubah Berita</h1>
            <p class="font-body text-body-sm text-on-surface-muted">Perbarui data berita. Slug tetap dipertahankan agar tautan lama tidak berubah.</p>
        </div>

        @include('admin.news._form', ['news' => $news])
    </main>
@endsection
