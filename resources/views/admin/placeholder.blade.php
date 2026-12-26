@extends('layouts.admin')

@section('title', $title . ' — Institut Informatika')

@section('content')
    <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 flex flex-col gap-6">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md md:text-headline-lg text-on-surface">{{ $title }}</h1>
            <p class="font-body text-body-sm text-on-surface-muted">{{ $description }}</p>
        </div>

        <section class="bg-surface-card border border-outline-subtle rounded-md p-6 shadow-card">
            <p class="font-body text-body-md text-on-surface-muted">
                Halaman {{ $title }} masih berupa placeholder. Fitur pengelolaan akan ditambahkan pada tahap berikutnya.
            </p>
        </section>
    </main>
@endsection
