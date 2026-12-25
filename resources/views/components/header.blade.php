@php
    $navItems = [
        ['label' => 'Beranda', 'href' => url('/'), 'active' => request()->routeIs('beranda')],
        ['label' => 'Profil', 'href' => url('/#sambutan'), 'active' => false],
        ['label' => 'Galeri Proyek', 'href' => route('proyek.index'), 'active' => request()->routeIs('proyek.*')],
        ['label' => 'Berita', 'href' => route('berita.index'), 'active' => request()->routeIs('berita.*')],
        ['label' => 'Pengumuman', 'href' => route('pengumuman.index'), 'active' => request()->routeIs('pengumuman.*')],
    ];
@endphp

<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-40 bg-surface-card border-b border-outline-subtle"
>
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-[72px] gap-4">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 min-h-touch-min focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded bg-primary text-on-primary font-headline text-title-md" aria-hidden="true">II</span>
                <span class="font-headline text-title-lg text-on-surface tracking-tight">Institut Informatika</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['href'] }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="inline-flex items-center min-h-touch-min px-3.5 py-2 rounded font-label text-label-lg transition-colors duration-state-change ease-state-change {{ $item['active'] ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-muted hover:text-primary hover:bg-primary-container' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ url('/login') }}" class="hidden md:inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <span class="font-label text-label-lg">Masuk</span>
                </a>

                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                    aria-controls="mobile-menu"
                    class="md:hidden inline-flex items-center justify-center min-h-touch-min min-w-[44px] p-2 rounded bg-surface-card text-on-surface border border-outline-subtle hover:bg-primary-container hover:text-primary transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true" x-show="!open">menu</span>
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true" x-show="open" x-cloak>close</span>
                </button>
            </div>
        </div>

        <div id="mobile-menu" x-show="open" x-cloak class="md:hidden border-t border-outline-subtle py-3" aria-label="Navigasi seluler">
            <nav class="flex flex-col gap-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['href'] }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="inline-flex items-center min-h-touch-min px-3 py-2.5 rounded font-label text-label-lg {{ $item['active'] ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-muted hover:text-primary hover:bg-primary-container' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="pt-2 mt-1 border-t border-outline-subtle">
                    <a href="{{ url('/login') }}" class="w-full inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change ease-state-change font-label text-label-lg">
                        Masuk
                    </a>
                </div>
            </nav>
        </div>
    </div>
</header>
