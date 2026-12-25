@props(['label'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm']) }}>
    {{ $label }}
</span>
