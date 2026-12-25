@props(['project'])

<a href="{{ url('/proyek/' . $project['slug']) }}" class="group h-full bg-surface-card border border-outline-subtle rounded-md overflow-hidden shadow-card hover:border-primary transition-colors duration-state-change flex flex-col">
    <div class="w-full aspect-video bg-surface-subtle overflow-hidden">
        <img src="{{ asset($project['image_path']) }}" alt="{{ $project['title'] }}" class="w-full h-full object-cover" loading="lazy">
    </div>
    <div class="p-6 flex flex-col gap-3 flex-1">
        <div class="flex flex-wrap gap-2">
            @foreach ($project['tags'] as $tag)
                <x-ui.tag-chip :label="$tag['name']" />
            @endforeach
        </div>
        <h3 class="font-title text-title-lg text-on-surface group-hover:text-primary transition-colors">{{ $project['title'] }}</h3>
        <p class="font-body text-body-sm text-on-surface-muted mt-auto">{{ $project['student_name'] }}</p>
    </div>
</a>
