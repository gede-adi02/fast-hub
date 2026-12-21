@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="space-y-6">
        <div class="space-y-1.5">
            <h2 class="text-2xl font-bold tracking-tight text-ink">Masuk ke FASTHub</h2>
            <p class="text-sm text-muted">Gunakan email dan password akun yang sudah terdaftar.</p>
        </div>

        @if (session('success'))
            <div role="status" class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900 dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-200">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-5 rounded-lg border border-line bg-surface p-6 sm:p-8">
            @csrf

            <div class="space-y-1.5">
                <label for="email" class="block text-sm font-medium text-ink">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nama@fasthub.test"
                    class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none"
                >
                @error('email')
                    <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-sm font-medium text-ink">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none"
                >
                @error('password')
                    <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover"
            >
                Masuk
            </button>
        </form>

        <p class="text-center text-sm text-muted">
            Belum memiliki akun mahasiswa?
            <a href="{{ route('register') }}" class="font-medium text-accent hover:underline">Daftar sekarang</a>
        </p>
    </div>
@endsection