@extends('layouts.public')

@section('title', 'Daftar Berita — Institut Informatika')

@section('content')
    <div id="daftar-berita" class="py-10 lg:py-14">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <div class="flex flex-col gap-2 max-w-prose">
                <h1 class="font-headline text-headline-lg text-on-surface">Berita Kampus</h1>
                <p class="font-body text-body-md text-on-surface-muted">
                    Kabar terbaru seputar kegiatan akademik, riset dosen dan mahasiswa, serta prestasi Institut Informatika.
                </p>
            </div>

            <section aria-label="Daftar berita kampus" class="flex flex-col gap-5">
                @foreach ($news as $newsItem)
                    <x-cards.article-list-card
                        :href="route('berita.show', $newsItem->slug)"
                        :title="$newsItem->title"
                        :date="$newsItem->published_at?->locale('id')->translatedFormat('j F Y') ?? '-'"
                        :summary="$newsItem->excerpt"
                        :image-path="$newsItem->image_path"
                        :image-alt="$newsItem->title"
                    />
                @endforeach
            </section>

            <x-ui.pagination
                :paginator="$news"
                label="berita"
                navigation-label="Paginasi daftar berita"
            />
        </div>
    </div>
@endsection
