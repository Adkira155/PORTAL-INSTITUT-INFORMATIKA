@props(['facility'])

@php
    $imageUrl = \App\Support\ImageUrl::for($facility->image_path);
@endphp

<article class="h-full bg-surface border border-outline-subtle rounded-md overflow-hidden shadow-card flex flex-col">
    @if ($imageUrl)
        <div class="w-full aspect-video bg-surface-subtle overflow-hidden">
            <img src="{{ $imageUrl }}" alt="{{ $facility->name }}" class="w-full h-full object-cover" loading="lazy">
        </div>
    @endif
    <div class="p-5 flex flex-col gap-1.5">
        <h3 class="font-title text-title-md text-on-surface">{{ $facility->name }}</h3>
        <p class="font-body text-body-sm text-on-surface-muted">{{ $facility->description }}</p>
    </div>
</article>
