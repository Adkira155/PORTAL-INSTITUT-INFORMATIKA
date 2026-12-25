@props(['announcement'])

<a href="{{ route('pengumuman.show', $announcement['slug']) }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-6 hover:bg-surface transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-inset">
    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
        @if (! empty($announcement['is_important']))
            <span class="inline-flex items-center self-start px-3 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm">Penting</span>
        @endif
        <span class="font-title text-title-md text-on-surface">{{ $announcement['title'] }}</span>
    </div>
    <span class="font-label text-label-md text-on-surface-muted tabular-nums shrink-0">
        {{ \Carbon\Carbon::parse($announcement['published_at'])->locale('id')->translatedFormat('j F Y') }}
    </span>
</a>
