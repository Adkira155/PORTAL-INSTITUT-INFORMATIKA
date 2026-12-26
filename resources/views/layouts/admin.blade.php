<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Institut Informatika')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col lg:flex-row">
    {{-- Drawer dan sidebar memakai state Alpine: sidebarOpen (mobile), tertutup di desktop? Tidak, desktop selalu tampil lewat lg:static. --}}
    <div
        x-data="{ sidebarOpen: false }"
        @keydown.escape.window="sidebarOpen = false"
        class="flex-1 flex flex-col lg:flex-row min-h-screen"
    >
        {{-- Backdrop drawer (mobile) --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-on-surface/40 lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Sidebar: drawer di mobile, tetap tampil di desktop --}}
        <aside
            id="admin-drawer"
            aria-label="Menu navigasi admin"
            class="fixed inset-y-0 left-0 z-50 w-[272px] max-w-[85vw] bg-surface-card border-r border-outline-subtle flex flex-col transition-transform duration-surface-enter ease-surface-enter lg:static lg:translate-x-0 lg:w-64 lg:shrink-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="h-16 px-4 border-b border-outline-subtle flex items-center justify-between gap-2 shrink-0">
                <a href="{{ route('beranda') }}" class="inline-flex items-center gap-2.5 min-h-touch-min focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-primary text-on-primary font-headline text-label-lg" aria-hidden="true">II</span>
                    <span class="font-headline text-title-md text-on-surface">Institut Informatika</span>
                </a>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    aria-label="Tutup menu admin"
                    class="lg:hidden inline-flex items-center justify-center min-h-touch-min min-w-[44px] p-2 rounded text-on-surface hover:bg-primary-container hover:text-primary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                >
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">close</span>
                </button>
            </div>

            @php
                $currentUser = auth()->user();
                $isAdmin = $currentUser?->role === 'admin';

                // Menu khusus admin disembunyikan untuk editor; pembatasan tetap di server lewat middleware role.
                $adminMenu = [
                    ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'admin_only' => false],
                    ['label' => 'Berita', 'icon' => 'article', 'route' => 'admin.berita.index', 'pattern' => 'admin.berita.*', 'admin_only' => false],
                    ['label' => 'Pengumuman', 'icon' => 'campaign', 'route' => 'admin.pengumuman.index', 'pattern' => 'admin.pengumuman.*', 'admin_only' => false],
                    ['label' => 'Portofolio Proyek', 'icon' => 'folder_special', 'route' => 'admin.proyek.index', 'pattern' => 'admin.proyek.*', 'admin_only' => false],
                    ['label' => 'Tag', 'icon' => 'sell', 'route' => 'admin.tag.index', 'pattern' => 'admin.tag.*', 'admin_only' => false],
                    ['label' => 'Program Studi', 'icon' => 'school', 'route' => 'admin.program-studi.index', 'pattern' => 'admin.program-studi.*', 'admin_only' => true],
                    ['label' => 'Fasilitas', 'icon' => 'apartment', 'route' => 'admin.fasilitas.index', 'pattern' => 'admin.fasilitas.*', 'admin_only' => true],
                    ['label' => 'Profil Institut', 'icon' => 'account_balance', 'route' => 'admin.profil.edit', 'pattern' => 'admin.profil.*', 'admin_only' => true],
                    ['label' => 'Pengguna', 'icon' => 'group', 'route' => 'admin.pengguna.index', 'pattern' => 'admin.pengguna.*', 'admin_only' => true],
                ];
            @endphp

            <nav class="flex-1 overflow-y-auto p-3 flex flex-col gap-1">
                @foreach ($adminMenu as $item)
                    @continue($item['admin_only'] && ! $isAdmin)
                    @if ($item['route'])
                        @php($active = request()->routeIs($item['pattern'] ?? $item['route']))
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($active) aria-current="page" @endif
                            class="inline-flex items-center gap-3 min-h-touch-min px-3.5 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change {{ $active ? 'bg-primary text-on-primary' : 'text-on-surface-muted hover:bg-primary-container hover:text-primary' }}"
                        >
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @else
                        <span
                            aria-disabled="true"
                            title="Halaman belum tersedia"
                            class="inline-flex items-center gap-3 min-h-touch-min px-3.5 py-2.5 rounded text-on-surface-muted/60 font-label text-label-lg cursor-not-allowed"
                        >
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </span>
                    @endif
                @endforeach
            </nav>

            <div class="p-3 border-t border-outline-subtle">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-3 w-full min-h-touch-min px-3.5 py-2.5 rounded text-error hover:bg-error/10 font-label text-label-lg transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-30 bg-surface-card border-b border-outline-subtle">
                <div class="h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <button
                            type="button"
                            @click="sidebarOpen = true"
                            :aria-expanded="sidebarOpen.toString()"
                            aria-label="Buka menu admin"
                            aria-controls="admin-drawer"
                            class="lg:hidden inline-flex items-center justify-center min-h-touch-min min-w-[44px] p-2 rounded bg-surface-card text-on-surface border border-outline-subtle hover:bg-primary-container hover:text-primary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                        >
                            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
                        </button>
                        <span class="font-headline text-title-md text-on-surface truncate">Panel Admin</span>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <span class="hidden sm:flex flex-col items-end leading-tight">
                            <span class="font-label text-label-md text-on-surface">{{ $currentUser?->name }}</span>
                            <span class="font-body text-body-sm text-on-surface-muted">{{ $isAdmin ? 'Admin' : 'Editor' }}</span>
                        </span>
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-container text-on-primary-container font-label text-label-md" aria-hidden="true">{{ strtoupper(mb_substr($currentUser?->name ?? 'AD', 0, 2)) }}</span>
                    </div>
                </div>
            </header>

            @yield('content')
        </div>
    </div>
</body>
</html>
