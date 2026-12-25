@extends('layouts.public')

@section('title', 'Beranda — Institut Informatika')

@section('content')
    <x-ui.section tone="hero">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-7 flex flex-col gap-6">
                <div class="flex items-center gap-2.5">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-accent" aria-hidden="true"></span>
                    <span class="font-label text-label-md text-on-surface-muted">Kampus Teknologi di Indonesia</span>
                </div>

                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">
                    {{ $siteProfile['hero_title'] }}
                </h1>

                <p class="font-body text-body-lg text-on-surface-muted max-w-prose text-pretty">
                    {{ $siteProfile['hero_tagline'] }}
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="#proyek-terbaru" class="inline-flex items-center justify-center gap-2 min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                        <span class="font-label text-label-lg">Lihat Proyek Mahasiswa</span>
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-md overflow-hidden border border-outline-subtle shadow-card bg-surface-subtle">
                    <img src="{{ asset($siteProfile['hero_image_path']) }}" alt="Mahasiswa Institut Informatika berkolaborasi di laboratorium inovasi kampus" class="w-full aspect-video object-cover">
                </div>
            </div>
        </div>
    </x-ui.section>

    <x-ui.section id="sambutan">
        <article class="bg-surface-card border border-outline-subtle rounded-md p-6 md:p-8 shadow-card">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-center">
                <div class="md:col-span-4 lg:col-span-3">
                    <div class="rounded-md overflow-hidden border border-outline-subtle bg-surface-subtle aspect-square">
                        <img src="{{ asset($siteProfile['welcome_image_path']) }}" alt="Foto {{ $siteProfile['welcome_name'] }}, {{ $siteProfile['welcome_position'] }}" class="w-full h-full object-cover" loading="lazy">
                    </div>
                </div>
                <div class="md:col-span-8 lg:col-span-9 flex flex-col gap-3">
                    <span class="font-label text-label-sm text-primary">Sambutan Pimpinan</span>
                    <h2 class="font-headline text-headline-md text-on-surface">{{ $siteProfile['welcome_name'] }}</h2>
                    <p class="font-label text-label-md text-on-surface-muted">{{ $siteProfile['welcome_position'] }}</p>
                    <p class="font-body text-body-md text-on-surface-muted max-w-prose text-pretty">
                        {{ $siteProfile['welcome_message'] }}
                    </p>
                </div>
            </div>
        </article>
    </x-ui.section>

    <x-ui.section id="visi-misi" tone="card">
        <x-ui.section-header title="Visi dan Misi" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            <article class="h-full bg-surface border border-outline-subtle rounded-md p-6 shadow-card flex flex-col gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-accent" aria-hidden="true"></span>
                    <h3 class="font-title text-title-lg text-on-surface">Visi</h3>
                </div>
                <p class="font-body text-body-md text-on-surface-muted text-pretty">
                    {{ $siteProfile['vision'] }}
                </p>
            </article>

            <article class="h-full bg-surface border border-outline-subtle rounded-md p-6 shadow-card flex flex-col gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-primary" aria-hidden="true"></span>
                    <h3 class="font-title text-title-lg text-on-surface">Misi</h3>
                </div>
                <ul class="flex flex-col gap-2 font-body text-body-md text-on-surface-muted list-disc pl-5">
                    @foreach (preg_split('/\r\n|\r|\n/', $siteProfile['mission']) as $mission)
                        @if (trim($mission) !== '')
                            <li>{{ trim($mission) }}</li>
                        @endif
                    @endforeach
                </ul>
            </article>
        </div>
    </x-ui.section>

    <x-ui.section id="program-studi">
        <x-ui.section-header
            title="Program Studi"
            description="Tiga program sarjana unggulan yang dirancang untuk kebutuhan industri teknologi modern."
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @foreach ($studyPrograms as $program)
                <x-cards.study-program-card :program="$program" />
            @endforeach
        </div>
    </x-ui.section>

    <x-ui.section id="fasilitas" tone="card">
        <x-ui.section-header
            title="Fasilitas"
            description="Lingkungan belajar dan laboratorium modern untuk mendukung riset mahasiswa."
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
            @foreach ($facilities as $facility)
                <x-cards.facility-card :facility="$facility" />
            @endforeach
        </div>
    </x-ui.section>

    <x-ui.section id="proyek-terbaru">
        <x-ui.section-header
            title="Proyek Terbaru"
            description="Karya pilihan mahasiswa dari berbagai bidang komputasi dan rekayasa."
            action-label="Lihat Semua Proyek"
            :action-href="route('proyek.index')"
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            @foreach ($projects as $project)
                <x-cards.project-card :project="$project" />
            @endforeach
        </div>
    </x-ui.section>

    <x-ui.section id="berita-terbaru" tone="card">
        <x-ui.section-header
            title="Berita Terbaru"
            action-label="Semua Berita"
            :action-href="route('berita.index')"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @foreach ($news as $newsItem)
                <x-cards.news-card :news="$newsItem" />
            @endforeach
        </div>
    </x-ui.section>

    <x-ui.section id="pengumuman" gap="gap-6">
        <x-ui.section-header title="Pengumuman" />

        <div class="bg-surface-card border border-outline-subtle rounded-md shadow-card divide-y divide-outline-subtle">
            @foreach ($announcements as $announcement)
                <x-cards.announcement-row :announcement="$announcement" />
            @endforeach
        </div>
    </x-ui.section>
@endsection
