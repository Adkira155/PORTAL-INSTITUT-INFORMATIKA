@extends('layouts.admin')

@section('title', 'Kelola Tag — Institut Informatika')

@section('content')
    <main id="admin-tags" class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-md md:text-headline-lg text-on-surface">Kelola Tag</h1>
                <p class="font-body text-body-sm text-on-surface-muted">Tambah, ubah, dan hapus tag portofolio proyek.</p>
            </div>

            <a
                href="{{ route('admin.tag.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 self-start sm:self-auto"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
                <span class="font-label text-label-lg">Tambah Tag</span>
            </a>
        </div>

        @if (session('status'))
            <p role="status" class="rounded border border-primary/30 bg-primary-container px-4 py-3 font-body text-body-md text-on-primary-container">
                {{ session('status') }}
            </p>
        @endif

        <section aria-label="Daftar tag" class="min-w-0 bg-surface-card border border-outline-subtle rounded-md shadow-card overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-outline-subtle flex items-center justify-between gap-2">
                <h2 class="font-title text-title-lg text-on-surface">Daftar Tag</h2>
                <span class="lg:hidden font-label text-label-sm text-on-surface-muted">Geser ke samping</span>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[560px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface border-b border-outline-subtle">
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted">Nama</th>
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted">Slug</th>
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted">Jumlah Proyek</th>
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-subtle">
                        @forelse ($tags as $tag)
                            <tr class="hover:bg-surface transition-colors">
                                <td class="py-3.5 px-4 font-title text-title-md text-on-surface">{{ $tag->name }}</td>
                                <td class="py-3.5 px-4 font-body text-body-md text-on-surface-muted">{{ $tag->slug }}</td>
                                <td class="py-3.5 px-4 font-body text-body-md text-on-surface-muted tabular-nums">{{ $tag->student_projects_count }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.tag.edit', $tag) }}"
                                            class="inline-flex items-center justify-center min-h-touch-min px-3 py-2 rounded text-primary hover:bg-primary-container font-label text-label-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                        >
                                            Ubah
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.tag.destroy', $tag) }}"
                                            class="inline"
                                            onsubmit="return confirm('Yakin ingin menghapus tag ini? Proyek yang memakai tag ini tidak dihapus, hanya tautannya yang dilepas.');"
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
                                <td colspan="4" class="py-10 px-4 text-center font-body text-body-md text-on-surface-muted">Belum ada tag.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 sm:p-5">
                <x-ui.pagination
                    :paginator="$tags"
                    label="tag"
                    navigationLabel="Paginasi daftar tag admin"
                    id="admin-tags-pagination"
                />
            </div>
        </section>
    </main>
@endsection
