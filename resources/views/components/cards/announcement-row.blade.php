@props(['announcement'])

<a href="{{ route('pengumuman.show', $announcement->slug) }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-6 hover:bg-surface transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-inset">
    <span class="font-title text-title-md text-on-surface">{{ $announcement->title }}</span>
    <span class="font-label text-label-md text-on-surface-muted tabular-nums shrink-0">
        {{ $announcement->published_at?->locale('id')->translatedFormat('j F Y') ?? '-' }}
    </span>
</a>
