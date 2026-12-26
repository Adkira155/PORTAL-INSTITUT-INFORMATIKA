@props(['news'])

@php
    $imageUrl = \App\Support\ImageUrl::for($news->image_path);
@endphp

<a href="{{ route('berita.show', $news->slug) }}" class="group h-full bg-surface border border-outline-subtle rounded-md overflow-hidden shadow-card hover:border-primary transition-colors duration-state-change flex flex-col focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
    @if ($imageUrl)
        <div class="w-full aspect-video bg-surface-subtle overflow-hidden">
            <img src="{{ $imageUrl }}" alt="{{ $news->title }}" class="w-full h-full object-cover" loading="lazy">
        </div>
    @endif
    <div class="p-6 flex flex-col gap-2">
        <span class="font-label text-label-sm text-on-surface-muted tabular-nums">
            {{ $news->published_at?->locale('id')->translatedFormat('j F Y') ?? '-' }}
        </span>
        <h3 class="font-title text-title-lg text-on-surface group-hover:text-primary transition-colors">{{ $news->title }}</h3>
        <p class="font-body text-body-md text-on-surface-muted text-pretty">{{ $news->excerpt }}</p>
    </div>
</a>
