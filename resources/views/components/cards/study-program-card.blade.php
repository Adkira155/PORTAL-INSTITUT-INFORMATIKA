@props(['program'])

<article class="h-full bg-surface-card border border-outline-subtle rounded-md p-6 shadow-card flex flex-col gap-3">
    <header class="flex flex-col gap-1">
        <span class="font-label text-label-sm text-primary">{{ $program['level'] }} • {{ $program['accreditation'] }}</span>
        <h3 class="font-title text-title-lg text-on-surface">{{ $program['name'] }}</h3>
    </header>
    <p class="font-body text-body-md text-on-surface-muted text-pretty">{{ $program['description'] }}</p>
</article>
