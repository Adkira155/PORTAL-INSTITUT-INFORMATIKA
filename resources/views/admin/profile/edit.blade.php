@extends('layouts.admin')

@section('title', 'Profil Institut — Institut Informatika')

@section('content')
    <main id="admin-profile" class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 flex flex-col gap-6">
        <div class="flex flex-col gap-2 max-w-3xl">
            <h1 class="font-headline text-headline-md md:text-headline-lg text-on-surface">Ubah Profil Institut</h1>
            <p class="font-body text-body-sm text-on-surface-muted">Ubah teks hero, sambutan, visi, dan misi yang tampil di halaman publik.</p>
        </div>

        @if (session('status'))
            <p role="status" class="max-w-3xl rounded border border-primary/30 bg-primary-container px-4 py-3 font-body text-body-md text-on-primary-container">
                {{ session('status') }}
            </p>
        @endif

        <form
            method="POST"
            action="{{ route('admin.profil.update') }}"
            class="max-w-3xl bg-surface-card border border-outline-subtle rounded-md p-4 sm:p-6 shadow-card flex flex-col gap-5"
            novalidate
        >
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-1.5">
                <label for="hero_title" class="font-label text-label-md text-on-surface">Judul Hero <span class="text-error" aria-hidden="true">*</span></label>
                <input
                    id="hero_title"
                    name="hero_title"
                    type="text"
                    maxlength="150"
                    value="{{ old('hero_title', $profile->hero_title ?? '') }}"
                    @error('hero_title') aria-invalid="true" aria-describedby="hero_title-error" @enderror
                    class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('hero_title') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
                >
                @error('hero_title')
                    <p id="hero_title-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                        <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="hero_tagline" class="font-label text-label-md text-on-surface">Tagline Hero <span class="text-error" aria-hidden="true">*</span></label>
                <textarea
                    id="hero_tagline"
                    name="hero_tagline"
                    rows="2"
                    maxlength="255"
                    @error('hero_tagline') aria-invalid="true" aria-describedby="hero_tagline-error" @enderror
                    class="w-full px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('hero_tagline') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
                >{{ old('hero_tagline', $profile->hero_tagline ?? '') }}</textarea>
                @error('hero_tagline')
                    <p id="hero_tagline-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                        <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="welcome_name" class="font-label text-label-md text-on-surface">Nama Penyambut <span class="text-error" aria-hidden="true">*</span></label>
                <input
                    id="welcome_name"
                    name="welcome_name"
                    type="text"
                    maxlength="150"
                    value="{{ old('welcome_name', $profile->welcome_name ?? '') }}"
                    @error('welcome_name') aria-invalid="true" aria-describedby="welcome_name-error" @enderror
                    class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('welcome_name') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
                >
                @error('welcome_name')
                    <p id="welcome_name-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                        <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="welcome_message" class="font-label text-label-md text-on-surface">Pesan Sambutan <span class="text-error" aria-hidden="true">*</span></label>
                <textarea
                    id="welcome_message"
                    name="welcome_message"
                    rows="5"
                    @error('welcome_message') aria-invalid="true" aria-describedby="welcome_message-error" @enderror
                    class="w-full px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('welcome_message') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
                >{{ old('welcome_message', $profile->welcome_message ?? '') }}</textarea>
                @error('welcome_message')
                    <p id="welcome_message-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                        <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="vision" class="font-label text-label-md text-on-surface">Visi <span class="text-error" aria-hidden="true">*</span></label>
                <textarea
                    id="vision"
                    name="vision"
                    rows="4"
                    @error('vision') aria-invalid="true" aria-describedby="vision-error" @enderror
                    class="w-full px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('vision') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
                >{{ old('vision', $profile->vision ?? '') }}</textarea>
                @error('vision')
                    <p id="vision-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                        <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="mission" class="font-label text-label-md text-on-surface">Misi <span class="text-error" aria-hidden="true">*</span></label>
                <textarea
                    id="mission"
                    name="mission"
                    rows="6"
                    @error('mission') aria-invalid="true" aria-describedby="mission-error" @enderror
                    class="w-full px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('mission') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
                >{{ old('mission', $profile->mission ?? '') }}</textarea>
                <p class="font-body text-body-sm text-on-surface-muted">Pisahkan tiap poin misi dengan baris baru.</p>
                @error('mission')
                    <p id="mission-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                        <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-outline-subtle">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    <span class="font-label text-label-lg">Simpan Perubahan</span>
                </button>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded border border-outline bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change font-label text-label-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                >
                    Batal
                </a>
            </div>
        </form>
    </main>
@endsection
