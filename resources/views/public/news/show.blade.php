@extends('layouts.public')

@section('title', ($news['detail_title'] ?? $news['list_title'] ?? $news['title']) . ' — Institut Informatika')

@section('content')
    @php
        $newsTitle = $news['detail_title'] ?? $news['list_title'] ?? $news['title'];
        $paragraphs = array_values(array_filter(
            preg_split('/\r\n|\r|\n/', trim($news['content'])),
            fn (string $paragraph) => trim($paragraph) !== ''
        ));
    @endphp

    <div class="py-8 lg:py-12">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
            <article class="max-w-[68ch] mx-auto flex flex-col gap-6">
                <div>
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 min-h-touch-min px-3 py-2 -ml-3 rounded text-primary hover:bg-primary-container transition-colors duration-state-change font-label text-label-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Berita</span>
                    </a>
                </div>

                <header class="flex flex-col gap-3">
                    <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-on-surface text-balance">
                        {{ $newsTitle }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 font-label text-label-md text-on-surface-muted tabular-nums">
                        <span>{{ $news['display_date'] }}</span>
                        @if (! empty($news['author_name']))
                            <span aria-hidden="true">•</span>
                            <span>Oleh {{ $news['author_name'] }}</span>
                        @endif
                    </div>
                </header>

                @if (! empty($news['image_path']))
                    <figure class="w-full rounded-md overflow-hidden border border-outline-subtle shadow-card bg-surface-subtle">
                        <img src="{{ asset($news['image_path']) }}" alt="{{ $news['image_alt'] ?? $newsTitle }}" class="w-full aspect-video object-cover">
                    </figure>
                @endif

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
