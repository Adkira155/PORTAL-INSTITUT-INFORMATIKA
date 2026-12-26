@php
    $isEdit = ($user ?? null) !== null;
    $action = $isEdit ? route('admin.pengguna.update', $user) : route('admin.pengguna.store');
@endphp

<form
    method="POST"
    action="{{ $action }}"
    class="max-w-2xl bg-surface-card border border-outline-subtle rounded-md p-4 sm:p-6 shadow-card flex flex-col gap-5"
    novalidate
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="flex flex-col gap-1.5">
        <label for="name" class="font-label text-label-md text-on-surface">Nama <span class="text-error" aria-hidden="true">*</span></label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="100"
            value="{{ old('name', $user->name ?? '') }}"
            autocomplete="name"
            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
            class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('name') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
        @error('name')
            <p id="name-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="email" class="font-label text-label-md text-on-surface">Email <span class="text-error" aria-hidden="true">*</span></label>
        <input
            id="email"
            name="email"
            type="email"
            maxlength="150"
            value="{{ old('email', $user->email ?? '') }}"
            autocomplete="email"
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
        <label for="role" class="font-label text-label-md text-on-surface">Peran <span class="text-error" aria-hidden="true">*</span></label>
        <select
            id="role"
            name="role"
            @error('role') aria-invalid="true" aria-describedby="role-error" @enderror
            class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('role') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
            <option value="editor" @selected(old('role', $user->role ?? 'editor') === 'editor')>Editor</option>
            <option value="admin" @selected(old('role', $user->role ?? 'editor') === 'admin')>Admin</option>
        </select>
        @error('role')
            <p id="role-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="flex flex-col gap-1.5">
            <label for="password" class="font-label text-label-md text-on-surface">Password @if (! $isEdit)<span class="text-error" aria-hidden="true">*</span>@endif</label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="new-password"
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                class="w-full min-h-touch-min px-3.5 py-2.5 rounded border bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
            >
            <p class="font-body text-body-sm text-on-surface-muted">
                {{ $isEdit ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.' }}
            </p>
            @error('password')
                <p id="password-error" role="alert" class="inline-flex items-start gap-1.5 pt-1 font-body text-body-sm text-error">
                    <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="password_confirmation" class="font-label text-label-md text-on-surface">Konfirmasi Password @if (! $isEdit)<span class="text-error" aria-hidden="true">*</span>@endif</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="w-full min-h-touch-min px-3.5 py-2.5 rounded border border-outline bg-surface-card text-on-surface font-body text-body-md focus:outline-none focus:ring-2 focus:border-primary focus:ring-primary/20"
            >
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-outline-subtle">
        <button
            type="submit"
            class="inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            <span class="font-label text-label-lg">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</span>
        </button>
        <a
            href="{{ route('admin.pengguna.index') }}"
            class="inline-flex items-center justify-center min-h-touch-min px-5 py-2.5 rounded border border-outline bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change font-label text-label-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
        >
            Batal
        </a>
    </div>
</form>
