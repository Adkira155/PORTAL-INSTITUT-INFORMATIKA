@extends('layouts.admin')

@section('title', 'Kelola Fasilitas — Institut Informatika')

@section('content')
    <main id="admin-facilities" class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-md md:text-headline-lg text-on-surface">Kelola Fasilitas</h1>
                <p class="font-body text-body-sm text-on-surface-muted">Tambah, ubah, dan hapus data fasilitas kampus.</p>
            </div>

            <a
                href="{{ route('admin.fasilitas.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 self-start sm:self-auto"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
                <span class="font-label text-label-lg">Tambah Fasilitas</span>
            </a>
        </div>

        @if (session('status'))
            <p role="status" class="rounded border border-primary/30 bg-primary-container px-4 py-3 font-body text-body-md text-on-primary-container">
                {{ session('status') }}
            </p>
        @endif

        <section aria-label="Daftar fasilitas" class="min-w-0 bg-surface-card border border-outline-subtle rounded-md shadow-card overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-outline-subtle flex items-center justify-between gap-2">
                <h2 class="font-title text-title-lg text-on-surface">Daftar Fasilitas</h2>
                <span class="lg:hidden font-label text-label-sm text-on-surface-muted">Geser ke samping</span>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[680px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface border-b border-outline-subtle">
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted">Gambar</th>
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted">Nama</th>
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted">Deskripsi</th>
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-subtle">
                        @forelse ($facilities as $facility)
                            <tr class="hover:bg-surface transition-colors">
                                <td class="py-3.5 px-4">
                                    @if ($facility->image_path)
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($facility->image_path) }}"
                                            alt="Gambar fasilitas {{ $facility->name }}"
                                            class="w-20 h-14 object-cover rounded border border-outline-subtle bg-surface-subtle"
                                        >
                                    @else
                                        <span class="font-body text-body-sm text-on-surface-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-title text-title-md text-on-surface">{{ $facility->name }}</td>
                                <td class="py-3.5 px-4 font-body text-body-md text-on-surface-muted">{{ \Illuminate\Support\Str::limit($facility->description, 90) }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.fasilitas.edit', $facility) }}"
                                            class="inline-flex items-center justify-center min-h-touch-min px-3 py-2 rounded text-primary hover:bg-primary-container font-label text-label-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                        >
                                            Ubah
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.fasilitas.destroy', $facility) }}"
                                            class="inline"
                                            onsubmit="return confirm('Yakin ingin menghapus fasilitas ini? Tindakan ini tidak dapat dibatalkan.');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center justify-center min-h-touch-min px-3 py-2 rounded text-error hover:bg-error/10 font-label text-label-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 px-4 text-center font-body text-body-md text-on-surface-muted">Belum ada fasilitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 sm:p-5">
                <x-ui.pagination
                    :paginator="$facilities"
                    label="fasilitas"
                    navigationLabel="Paginasi daftar fasilitas admin"
                    id="admin-facilities-pagination"
                />
            </div>
        </section>
    </main>
@endsection
