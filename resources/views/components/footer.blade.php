<footer class="bg-surface-card border-t border-outline-subtle mt-auto">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
            <div class="md:col-span-6 flex flex-col gap-2">
                <span class="font-headline text-title-lg text-on-surface">Institut Informatika</span>
                <p class="font-body text-body-md text-on-surface-muted">
                    Jl. Teknologi Raya No. 88, Bandung 40132, Jawa Barat, Indonesia
                </p>
                <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
                    Telp: (022) 555-0192 • Email: info@institutinformatika.ac.id
                </p>
            </div>

            <nav aria-label="Tautan footer" class="md:col-span-6 flex flex-wrap md:justify-end gap-x-2 gap-y-1">
                <a href="{{ url('/') }}" class="inline-flex items-center min-h-touch-min px-3 py-2 rounded text-on-surface-muted hover:text-primary font-label text-label-md">Beranda</a>
                <a href="{{ url('/#sambutan') }}" class="inline-flex items-center min-h-touch-min px-3 py-2 rounded text-on-surface-muted hover:text-primary font-label text-label-md">Profil</a>
                <a href="{{ route('proyek.index') }}" class="inline-flex items-center min-h-touch-min px-3 py-2 rounded text-on-surface-muted hover:text-primary font-label text-label-md">Galeri Proyek</a>
                <a href="{{ route('berita.index') }}" class="inline-flex items-center min-h-touch-min px-3 py-2 rounded text-on-surface-muted hover:text-primary font-label text-label-md">Berita</a>
                <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center min-h-touch-min px-3 py-2 rounded text-on-surface-muted hover:text-primary font-label text-label-md">Pengumuman</a>
            </nav>
        </div>

        <div class="pt-6 mt-6 border-t border-outline-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <p class="font-body text-body-sm text-on-surface-muted">
                © {{ date('Y') }} Institut Informatika. Seluruh hak cipta dilindungi.
            </p>
        </div>
    </div>
</footer>
