@extends('layouts.admin')

@section('title', 'Kelola Pengguna — Institut Informatika')

@section('content')
    <main id="admin-users" class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-md md:text-headline-lg text-on-surface">Kelola Pengguna</h1>
                <p class="font-body text-body-sm text-on-surface-muted">Tambah, ubah, dan hapus akun admin dan editor.</p>
            </div>

            <a
                href="{{ route('admin.pengguna.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 self-start sm:self-auto"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
                <span class="font-label text-label-lg">Tambah Pengguna</span>
            </a>
        </div>

        @if (session('status'))
            <p role="status" class="rounded border border-primary/30 bg-primary-container px-4 py-3 font-body text-body-md text-on-primary-container">
                {{ session('status') }}
            </p>
        @endif

        @if ($errors->has('delete'))
            <p role="alert" class="inline-flex items-start gap-2 rounded border border-error/30 bg-error/10 px-4 py-3 font-body text-body-md text-error">
                <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">error</span>
                <span>{{ $errors->first('delete') }}</span>
            </p>
        @endif

        <section aria-label="Daftar pengguna" class="min-w-0 bg-surface-card border border-outline-subtle rounded-md shadow-card overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-outline-subtle flex items-center justify-between gap-2">
                <h2 class="font-title text-title-lg text-on-surface">Daftar Pengguna</h2>
                <span class="lg:hidden font-label text-label-sm text-on-surface-muted">Geser ke samping</span>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[760px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface border-b border-outline-subtle">
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted">Nama</th>
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted">Email</th>
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted">Peran</th>
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted">Jumlah Konten</th>
                            <th scope="col" class="py-3.5 px-4 font-label text-label-md text-on-surface-muted text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-subtle">
                        @forelse ($users as $user)
                            @php
                                $isSelf = auth()->id() === $user->id;
                                $contentCount = $user->news_count + $user->announcements_count + $user->student_projects_count;
                            @endphp
                            <tr class="hover:bg-surface transition-colors">
                                <td class="py-3.5 px-4">
                                    <span class="font-title text-title-md text-on-surface">{{ $user->name }}</span>
                                    @if ($isSelf)
                                        <span class="inline-flex items-center ml-1.5 px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Anda</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-body text-body-md text-on-surface-muted">{{ $user->email }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full font-label text-label-sm {{ $user->role === 'admin' ? 'bg-primary-container text-on-primary-container' : 'bg-accent text-on-accent' }}">
                                        {{ $user->role === 'admin' ? 'Admin' : 'Editor' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-body text-body-md text-on-surface-muted tabular-nums">{{ $contentCount }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.pengguna.edit', $user) }}"
                                            class="inline-flex items-center justify-center min-h-touch-min px-3 py-2 rounded text-primary hover:bg-primary-container font-label text-label-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                        >
                                            Ubah
                                        </a>
                                        @if ($isSelf || $contentCount > 0)
                                            <span
                                                title="{{ $isSelf ? 'Akun sendiri tidak dapat dihapus.' : 'Masih memiliki konten sehingga tidak dapat dihapus.' }}"
                                                class="inline-flex items-center justify-center min-h-touch-min px-3 py-2 rounded text-on-surface-muted/60 font-label text-label-md cursor-not-allowed"
                                            >
                                                Hapus
                                            </span>
                                        @else
                                            <form
                                                method="POST"
                                                action="{{ route('admin.pengguna.destroy', $user) }}"
                                                class="inline"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini? Tindakan ini tidak dapat dibatalkan.');"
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
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 px-4 text-center font-body text-body-md text-on-surface-muted">Belum ada pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 sm:p-5">
                <x-ui.pagination
                    :paginator="$users"
                    label="pengguna"
                    navigationLabel="Paginasi daftar pengguna admin"
                    id="admin-users-pagination"
                />
            </div>
        </section>
    </main>
@endsection
