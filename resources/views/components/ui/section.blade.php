@props([
    'id' => null,
    'tone' => 'default',
    'gap' => 'gap-8',
])

@php
    $toneClasses = [
        'card' => 'bg-surface-card border-y border-outline-subtle',
        'hero' => 'bg-surface-card border-b border-outline-subtle',
    ];
@endphp

<section @if ($id) id="{{ $id }}" @endif class="py-12 lg:py-16 {{ $toneClasses[$tone] ?? '' }}">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col {{ $gap }}">
        {{ $slot }}
    </div>
</section>
