@extends('layouts.app')

@section('title', $admin ? 'Ubah Akun Admin' : 'Tambah Akun Admin')

@section('content')
    @php
        $isSelf = $admin && $admin->id === auth()->id();
    @endphp

    <div class="mx-auto max-w-2xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('admin.admins.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke kelola Admin
        </a>

        <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink">
            {{ $admin ? 'Ubah akun Admin' : 'Tambah akun Admin' }}
        </h1>
        <p class="mt-1 text-sm text-muted">Role akun ditetapkan sebagai ADMIN dan tidak dapat diubah.</p>

        <form action="{{ $admin ? route('admin.admins.update', $admin) : route('admin.admins.store') }}" method="POST" class="mt-6 space-y-5 rounded-lg border border-line bg-surface p-6 sm:p-8">
            @csrf
            @if ($admin)
                @method('PUT')
            @endif

            <div class="space-y-1.5">
                <label for="full_name" class="block text-sm font-medium text-ink">Nama lengkap</label>
                <input id="full_name" name="full_name" type="text" required maxlength="100" value="{{ old('full_name', $admin?->full_name) }}"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                @error('full_name') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="email" class="block text-sm font-medium text-ink">Email</label>
                <input id="email" name="email" type="email" required maxlength="100" value="{{ old('email', $admin?->email) }}"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                @error('email') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="nim" class="block text-sm font-medium text-ink">NIM (opsional)</label>
                    <input id="nim" name="nim" type="text" maxlength="20" value="{{ old('nim', $admin?->nim) }}"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm tabular-nums text-ink focus:border-accent focus:outline-none">
                    @error('nim') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="study_program" class="block text-sm font-medium text-ink">Program studi (opsional)</label>
                    <input id="study_program" name="study_program" type="text" maxlength="100" value="{{ old('study_program', $admin?->study_program) }}"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                    @error('study_program') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-medium text-ink">
                        {{ $admin ? 'Password baru (opsional)' : 'Password' }}
                    </label>
                    <input id="password" name="password" type="password" @required(! $admin) minlength="8" autocomplete="new-password"
                           placeholder="{{ $admin ? 'Kosongkan bila tidak diganti' : 'Minimal 8 karakter' }}"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                </div>
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-sm font-medium text-ink">Konfirmasi password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" @required(! $admin) minlength="8" autocomplete="new-password"
                           placeholder="Ulangi password"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                </div>
            </div>
            @error('password') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror

            <div class="pt-1">
                @if ($isSelf)
                    <input type="hidden" name="is_active" value="1">
                    <p class="text-xs text-muted">Status aktif dikunci karena ini adalah akun yang sedang Anda gunakan.</p>
                @else
                    <input type="hidden" name="is_active" value="0">
                    <label class="inline-flex items-center gap-2.5 text-sm text-ink">
                        <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $admin ? $admin->is_active : true))
                               class="h-4 w-4 rounded border-line text-accent focus:ring-accent">
                        Akun aktif (dapat login ke panel Admin)
                    </label>
                @endif
            </div>

            <div class="flex items-center gap-3 border-t border-line pt-5">
                <button type="submit" class="rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                    {{ $admin ? 'Simpan perubahan' : 'Simpan akun' }}
                </button>
                <a href="{{ route('admin.admins.index') }}" class="rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-medium text-ink hover:bg-subtle">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection