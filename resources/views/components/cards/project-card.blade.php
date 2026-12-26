@props([
    'project',
    'showYear' => false,
    'headingLevel' => 3,
])

@php
    $imageUrl = \App\Support\ImageUrl::for($project->image_path);
@endphp

<a href="{{ route('proyek.show', $project->slug) }}" class="group h-full bg-surface-card border border-outline-subtle rounded-md overflow-hidden shadow-card hover:border-primary transition-colors duration-state-change flex flex-col focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
    @if ($imageUrl)
        <div class="w-full aspect-video bg-surface-subtle overflow-hidden">
            <img src="{{ $imageUrl }}" alt="{{ $project->title }}" class="w-full h-full object-cover" loading="lazy">
        </div>
    @endif
    <div class="p-6 flex flex-col gap-3 flex-1">
        <div class="flex flex-wrap gap-2">
            @foreach ($project->tags as $tag)
                <x-ui.tag-chip :label="$tag->name" />
            @endforeach
        </div>
        @if ($headingLevel === 2)
            <h2 class="font-title text-title-lg text-on-surface group-hover:text-primary transition-colors">{{ $project->title }}</h2>
        @else
            <h3 class="font-title text-title-lg text-on-surface group-hover:text-primary transition-colors">{{ $project->title }}</h3>
        @endif
        <p class="font-body text-body-sm text-on-surface-muted mt-auto {{ $showYear ? 'tabular-nums' : '' }}">
            {{ $project->student_name }}@if ($showYear) • {{ $project->year }}@endif
        </p>
    </div>
</a>
