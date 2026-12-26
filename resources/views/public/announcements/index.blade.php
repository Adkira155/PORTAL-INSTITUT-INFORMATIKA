@extends('layouts.public')

@section('title', 'Pengumuman — Institut Informatika')

@section('content')
    <div id="daftar-pengumuman" class="py-10 lg:py-14">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <div class="flex flex-col gap-2 max-w-prose">
                <h1 class="font-headline text-headline-lg text-on-surface">Pengumuman Kampus</h1>
                <p class="font-body text-body-md text-on-surface-muted">
                    Informasi resmi terbaru seputar kegiatan akademik, kemahasiswaan, dan layanan Institut Informatika.
                </p>
            </div>

            <section aria-label="Daftar pengumuman kampus" class="flex flex-col gap-5">
                @foreach ($announcements as $announcement)
                    @php
                        $summary = \Illuminate\Support\Str::limit(
                            str_replace(["\r\n", "\r", "\n"], ' ', $announcement->content),
                            160
                        );
                    @endphp

                    <x-cards.article-list-card
                        :href="route('pengumuman.show', $announcement->slug)"
                        :title="$announcement->title"
                        :date="$announcement->published_at?->locale('id')->translatedFormat('j F Y') ?? '-'"
                        :summary="$summary"
                    />
                @endforeach
            </section>

            <x-ui.pagination
                :paginator="$announcements"
                label="pengumuman"
                navigation-label="Paginasi daftar pengumuman"
            />
        </div>
    </div>
@endsection
