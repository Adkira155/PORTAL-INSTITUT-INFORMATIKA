@extends('layouts.public')

@section('title', 'Galeri Proyek Mahasiswa — Institut Informatika')

@section('content')
    <div id="galeri-proyek" class="py-10 lg:py-14">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <section class="flex flex-col gap-6">
                <div class="flex flex-col gap-2 max-w-prose">
                    <h1 class="font-headline text-headline-lg text-on-surface">Galeri Proyek Mahasiswa</h1>
                    <p class="font-body text-body-md text-on-surface-muted">
                        Eksplorasi karya tugas akhir, prototipe laboratorium, dan inovasi teknologi mahasiswa Institut Informatika.
                    </p>
                </div>

                <div id="filter-chips" role="group" aria-label="Filter tag proyek" class="flex flex-wrap items-center gap-2.5">
                    <x-ui.filter-chip
                        label="Semua"
                        :href="route('proyek.index')"
                        :active="$activeTag === null"
                    />

                    @foreach ($tags as $tag)
                        <x-ui.filter-chip
                            :label="$tag['name']"
                            :href="route('proyek.index', ['tag' => $tag['slug']])"
                            :active="$activeTag === $tag['slug']"
                        />
                    @endforeach
                </div>
            </section>

            <section aria-label="Daftar proyek mahasiswa" class="flex flex-col gap-8">
                @if ($projects->isEmpty())
                    <div id="empty-state" class="bg-surface-card border border-outline-subtle rounded-md p-10 text-center shadow-card flex flex-col items-center gap-4">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-primary-container text-primary" aria-hidden="true">
                            <span class="material-symbols-outlined text-[24px]">folder_off</span>
                        </span>
                        <p class="font-title text-title-lg text-on-surface">Belum ada proyek dengan tag ini</p>
                        <p class="font-body text-body-md text-on-surface-muted max-w-prose">
                            Silakan pilih kategori tag lain atau tampilkan seluruh karya mahasiswa.
                        </p>
                        <a href="{{ route('proyek.index') }}" class="inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change font-label text-label-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            Tampilkan Semua Proyek
                        </a>
                    </div>
                @else
                    <div id="project-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                        @foreach ($projects as $project)
                            <x-cards.project-card :project="$project" :show-year="true" :heading-level="2" />
                        @endforeach
                    </div>

                    <x-ui.pagination :paginator="$projects" />
                @endif
            </section>
        </div>
    </div>
@endsection
