@extends('layouts.public')

@section('title', $announcement['title'] . ' — Institut Informatika')

@section('content')
    @php
        $paragraphs = array_values(array_filter(
            preg_split('/\r\n|\r|\n/', trim($announcement['content'])),
            fn (string $paragraph) => trim($paragraph) !== ''
        ));
    @endphp

    <div class="py-8 lg:py-12">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
            <article class="max-w-[68ch] mx-auto flex flex-col gap-6">
                <div>
                    <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center gap-2 min-h-touch-min px-3 py-2 -ml-3 rounded text-primary hover:bg-primary-container transition-colors duration-state-change font-label text-label-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Pengumuman</span>
                    </a>
                </div>

                <header class="flex flex-col gap-3">
                    @if (! empty($announcement['is_important']))
                        <span class="inline-flex items-center self-start px-3 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm">Penting</span>
                    @endif
                    <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-on-surface text-balance">
                        {{ $announcement['title'] }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 font-label text-label-md text-on-surface-muted tabular-nums">
                        <span>{{ $announcement['display_date'] }}</span>
                    </div>
                </header>

                <div class="bg-surface-card border border-outline-subtle rounded-md p-6 sm:p-8 shadow-card flex flex-col gap-5">
                    @foreach ($paragraphs as $index => $paragraph)
                        <p class="font-body {{ $index === 0 ? 'text-body-lg text-on-surface' : 'text-body-md text-on-surface-muted' }} text-pretty">
                            {{ trim($paragraph) }}
                        </p>
                    @endforeach
                </div>
            </article>
        </div>
    </div>
@endsection
