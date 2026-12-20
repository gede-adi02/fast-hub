@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
    <div class="space-y-6">
        <div class="space-y-1.5">
            <h2 class="text-2xl font-bold tracking-tight text-ink">Buat akun mahasiswa</h2>
            <p class="text-sm text-muted">Registrasi mandiri otomatis terdaftar sebagai akun mahasiswa (User).</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-4 rounded-lg border border-line bg-surface p-6 sm:p-8">
            @csrf

            <div class="space-y-1.5">
                <label for="nim" class="block text-sm font-medium text-ink">NIM</label>
                <input
                    id="nim"
                    name="nim"
                    type="text"
                    value="{{ old('nim') }}"
                    required
                    maxlength="20"
                    placeholder="Contoh: 2401010010"
                    class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm tabular-nums text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none"
                >
                @error('nim')
                    <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="full_name" class="block text-sm font-medium text-ink">Nama lengkap</label>
                <input
                    id="full_name"
                    name="full_name"
                    type="text"
                    value="{{ old('full_name') }}"
                    required
                    maxlength="100"
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap"
                    class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none"
                >
                @error('full_name')
                    <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="study_program" class="block text-sm font-medium text-ink">Program studi</label>
                <input
                    id="study_program"
                    name="study_program"
                    type="text"
                    value="{{ old('study_program') }}"
                    required
                    maxlength="100"
                    placeholder="Contoh: Informatika"
                    class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none"
                >
                @error('study_program')
                    <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="email" class="block text-sm font-medium text-ink">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    maxlength="100"
                    autocomplete="email"
                    placeholder="nama@fasthub.test"
                    class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none"
                >
                @error('email')
                    <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-medium text-ink">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none"
                    >
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-sm font-medium text-ink">Konfirmasi password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                        class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none"
                    >
                </div>
            </div>
            @error('password')
                <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
            @enderror

            <button
                type="submit"
                class="mt-2 w-full rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover"
            >
                Buat akun
            </button>
        </form>

        <p class="text-center text-sm text-muted">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-medium text-accent hover:underline">Masuk di sini</a>
        </p>
    </div>
@endsection