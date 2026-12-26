@extends('layouts.public')

@section('title', $project->title . ' — Institut Informatika')

@section('content')
    @php
        $paragraphs = array_values(array_filter(
            preg_split('/\r\n|\r|\n/', trim($project->description)),
            fn (string $paragraph) => trim($paragraph) !== ''
        ));
        $imageUrl = \App\Support\ImageUrl::for($project->image_path);
    @endphp

    <div class="py-8 lg:py-12">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div>
                <a href="{{ route('proyek.index') }}" class="inline-flex items-center gap-2 min-h-touch-min px-3 py-2 -ml-3 rounded text-primary hover:bg-primary-container transition-colors duration-state-change font-label text-label-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Galeri</span>
                </a>
            </div>

            <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-on-surface text-balance">
                {{ $project->title }}
            </h1>

            @if ($imageUrl)
                <div class="w-full rounded-md overflow-hidden border border-outline-subtle shadow-card bg-surface-subtle">
                    <img src="{{ $imageUrl }}" alt="{{ $project->title }}" class="w-full aspect-video max-h-[480px] object-cover">
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start pt-2">
                <aside aria-label="Informasi proyek" class="lg:col-span-4 lg:order-2 bg-surface-card border border-outline-subtle rounded-md p-6 shadow-card flex flex-col gap-5">
                    <h2 class="font-title text-title-lg text-on-surface">Informasi Proyek</h2>

                    <dl class="flex flex-col gap-4 divide-y divide-outline-subtle">
                        <div class="flex flex-col gap-1">
                            <dt class="font-label text-label-sm text-on-surface-muted">Nama Mahasiswa</dt>
                            <dd class="font-title text-title-md text-on-surface">{{ $project->student_name }}</dd>
                        </div>

                        <div class="pt-4 flex flex-col gap-1">
                            <dt class="font-label text-label-sm text-on-surface-muted">NIM</dt>
                            <dd class="font-body text-body-md text-on-surface tabular-nums">{{ $project->student_nim }}</dd>
                        </div>

                        <div class="pt-4 flex flex-col gap-1">
                            <dt class="font-label text-label-sm text-on-surface-muted">Tahun</dt>
                            <dd class="font-body text-body-md text-on-surface tabular-nums">{{ $project->year }}</dd>
                        </div>

                        <div class="pt-4 flex flex-col gap-2">
                            <dt class="font-label text-label-sm text-on-surface-muted">Tag</dt>
                            <dd class="flex flex-wrap gap-2">
                                @foreach ($project->tags as $tag)
                                    <x-ui.tag-chip :label="$tag->name" />
                                @endforeach
                            </dd>
                        </div>
                    </dl>
                </aside>

                <div class="lg:col-span-8 lg:order-1 flex flex-col gap-6">
                    <div class="bg-surface-card border border-outline-subtle rounded-md p-6 md:p-8 shadow-card flex flex-col gap-5">
                        <h2 class="font-headline text-headline-md text-on-surface">Deskripsi Proyek</h2>

                        <div class="flex flex-col gap-4 max-w-prose">
                            @foreach ($paragraphs as $paragraph)
                                <p class="font-body text-body-md text-on-surface-muted text-pretty">
                                    {{ trim($paragraph) }}
                                </p>
                            @endforeach
                        </div>

                        @if ($project->demo_url || $project->repo_url)
                            <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-outline-subtle">
                                @if ($project->demo_url)
                                    <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                                        <span class="font-label text-label-lg">Buka Demo</span>
                                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">open_in_new</span>
                                    </a>
                                @endif

                                @if ($project->repo_url)
                                    <a href="{{ $project->repo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 min-h-touch-min px-5 py-2.5 rounded bg-surface-card text-primary border border-primary hover:bg-primary-container transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">code</span>
                                        <span class="font-label text-label-lg">Lihat Repositori</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
