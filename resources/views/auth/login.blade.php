<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Institut Informatika</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col items-center justify-center p-4 sm:p-6">
    <main class="w-full max-w-[420px] flex flex-col gap-6">
        <div class="flex flex-col items-center gap-2 text-center">
            <a href="{{ route('beranda') }}" class="inline-flex items-center gap-2.5 min-h-touch-min focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded bg-primary text-on-primary font-headline text-title-md" aria-hidden="true">II</span>
                <span class="font-headline text-title-lg text-on-surface tracking-tight">Institut Informatika</span>
            </a>
        </div>

        <section aria-label="Formulir masuk" class="bg-surface-card border border-outline-subtle rounded-md p-6 sm:p-8 shadow-card flex flex-col gap-6">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-md text-on-surface">Masuk</h1>
                <p class="font-body text-body-sm text-on-surface-muted">Gunakan akun resmi Institut Informatika untuk mengakses panel pengelolaan.</p>
            </div>

            @if (session('status'))
                <p role="status" class="rounded border border-primary/30 bg-primary-container px-3.5 py-2.5 font-body text-body-sm text-on-primary-container">
                    {{ session('status') }}
                </p>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="flex flex-col gap-4" novalidate>
                @csrf
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-label text-label-md text-on-surface">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        value="{{ old('email') }}"
                        placeholder="nama@institutinformatika.ac.id"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
                    >
                    @error('email')
                        <p id="email-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                            <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="font-label text-label-md text-on-surface">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
                    >
                    @error('password')
                        <p id="password-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                            <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 mt-1 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <span class="font-label text-label-lg">Masuk</span>
                </button>
            </form>
        </section>

        <div class="text-center">
            <a href="{{ route('beranda') }}" class="inline-flex items-center justify-center min-h-touch-min px-3 py-2 rounded text-on-surface-muted hover:text-primary font-label text-label-md transition-colors">
                Kembali ke Beranda
            </a>
        </div>
    </main>
</body>
</html>
