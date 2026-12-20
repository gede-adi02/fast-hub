@extends('layouts.app')

@section('title', $user ? 'Ubah Akun Mahasiswa' : 'Tambah Akun Mahasiswa')

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke kelola User
        </a>

        <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink">
            {{ $user ? 'Ubah akun mahasiswa' : 'Tambah akun mahasiswa' }}
        </h1>
        <p class="mt-1 text-sm text-muted">Role akun ditetapkan sebagai USER dan tidak dapat diubah.</p>

        <form action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="mt-6 space-y-5 rounded-lg border border-line bg-surface p-6 sm:p-8">
            @csrf
            @if ($user)
                @method('PUT')
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="nim" class="block text-sm font-medium text-ink">NIM</label>
                    <input id="nim" name="nim" type="text" required maxlength="20" value="{{ old('nim', $user?->nim) }}"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm tabular-nums text-ink focus:border-accent focus:outline-none">
                    @error('nim') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="study_program" class="block text-sm font-medium text-ink">Program studi</label>
                    <input id="study_program" name="study_program" type="text" required maxlength="100" value="{{ old('study_program', $user?->study_program) }}"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                    @error('study_program') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="full_name" class="block text-sm font-medium text-ink">Nama lengkap</label>
                <input id="full_name" name="full_name" type="text" required maxlength="100" value="{{ old('full_name', $user?->full_name) }}"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                @error('full_name') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="email" class="block text-sm font-medium text-ink">Email</label>
                <input id="email" name="email" type="email" required maxlength="100" value="{{ old('email', $user?->email) }}"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                @error('email') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-medium text-ink">
                        {{ $user ? 'Password baru (opsional)' : 'Password' }}
                    </label>
                    <input id="password" name="password" type="password" @required(! $user) minlength="8" autocomplete="new-password"
                           placeholder="{{ $user ? 'Kosongkan bila tidak diganti' : 'Minimal 8 karakter' }}"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                </div>
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-sm font-medium text-ink">Konfirmasi password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" @required(! $user) minlength="8" autocomplete="new-password"
                           placeholder="Ulangi password"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                </div>
            </div>
            @error('password') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror

            <div class="pt-1">
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex items-center gap-2.5 text-sm text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $user ? $user->is_active : true))
                           class="h-4 w-4 rounded border-line text-accent focus:ring-accent">
                    Akun aktif (dapat login ke FASTHub)
                </label>
            </div>

            <div class="flex items-center gap-3 border-t border-line pt-5">
                <button type="submit" class="rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                    {{ $user ? 'Simpan perubahan' : 'Simpan akun' }}
                </button>
                <a href="{{ route('admin.users.index') }}" class="rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-medium text-ink hover:bg-subtle">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection