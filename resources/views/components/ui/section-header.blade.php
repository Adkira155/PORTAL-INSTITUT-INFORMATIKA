@props([
    'title',
    'description' => null,
    'actionLabel' => null,
    'actionHref' => null,
])

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div class="flex flex-col gap-2 max-w-prose">
        <h2 class="font-headline text-headline-lg text-on-surface">{{ $title }}</h2>
        @if ($description)
            <p class="font-body text-body-md text-on-surface-muted">{{ $description }}</p>
        @endif
    </div>

    @if ($actionLabel && $actionHref)
        <a href="{{ $actionHref }}" class="inline-flex items-center gap-1.5 min-h-touch-min px-4 py-2 rounded text-primary hover:bg-primary-container transition-colors duration-state-change font-label text-label-lg shrink-0">
            <span>{{ $actionLabel }}</span>
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
        </a>
    @endif
</div>
