@props([
    'href',
    'title',
    'date',
    'summary',
    'imagePath' => null,
    'imageAlt' => null,
    'badge' => null,
    'headingLevel' => 2,
])

<a href="{{ $href }}" class="group bg-surface-card border border-outline-subtle rounded-md overflow-hidden shadow-card hover:border-primary transition-colors duration-state-change flex flex-col md:flex-row focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
    @if ($imagePath)
        <div class="w-full md:w-72 shrink-0 aspect-video md:aspect-auto bg-surface-subtle overflow-hidden">
            <img src="{{ \App\Support\ImageUrl::for($imagePath) }}" alt="{{ $imageAlt ?? $title }}" class="w-full h-full object-cover" loading="lazy">
        </div>
    @endif

    <div class="p-6 flex flex-col justify-center gap-2 flex-1">
        <div class="flex flex-wrap items-center gap-2">
            @if ($badge)
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm">{{ $badge }}</span>
            @endif
            <span class="font-label text-label-md text-on-surface-muted tabular-nums">{{ $date }}</span>
        </div>

        @if ($headingLevel === 2)
            <h2 class="font-title text-title-lg text-on-surface group-hover:text-primary transition-colors">{{ $title }}</h2>
        @else
            <h3 class="font-title text-title-lg text-on-surface group-hover:text-primary transition-colors">{{ $title }}</h3>
        @endif

        <p class="font-body text-body-md text-on-surface-muted max-w-prose text-pretty">{{ $summary }}</p>
    </div>
</a>
