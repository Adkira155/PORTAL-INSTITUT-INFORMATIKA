@props([
    'label',
    'href',
    'active' => false,
])

<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    class="inline-flex items-center justify-center min-h-touch-min px-4 py-2 rounded-full border font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 {{ $active ? 'bg-primary text-on-primary border-primary' : 'bg-transparent text-on-surface border-outline hover:border-primary hover:text-primary' }}"
>
    {{ $label }}
</a>
