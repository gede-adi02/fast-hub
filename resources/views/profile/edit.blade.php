@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="border-b border-line pb-6">
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Profil saya</h1>
            <p class="mt-1.5 text-sm text-muted">
                Perbarui informasi akun dan ubah password Anda. Role akun ditetapkan sebagai <span class="font-medium text-ink">{{ $user->role->value }}</span>.
            </p>
        </header>

        <div class="mt-8 grid gap-8 lg:grid-cols-12">
            {{-- Form data profil --}}
            <section class="lg:col-span-7">
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-5 rounded-lg border border-line bg-surface p-6 sm:p-8">
                    @csrf
                    @method('PUT')

                    <div class="space-y-1">
                        <h2 class="text-base font-semibold text-ink">Informasi akun</h2>
                        <p class="text-xs text-muted">NIM bersifat tetap. Hubungi Admin bila terdapat kesalahan data NIM.</p>
                    </div>

                    @if ($user->nim || $user->isUser())
                        <div class="space-y-1.5">
                            <span class="block text-sm font-medium text-ink">NIM</span>
                            <p class="rounded-md border border-line bg-subtle px-3.5 py-2.5 text-sm tabular-nums text-muted">
                                {{ $user->nim ?? 'Belum diisi' }}
                            </p>
                        </div>
                    @endif

                    <div class="space-y-1.5">
                        <label for="full_name" class="block text-sm font-medium text-ink">Nama lengkap</label>
                        <input id="full_name" name="full_name" type="text" required maxlength="100"
                               value="{{ old('full_name', $user->full_name) }}"
                               autocomplete="name"
                               class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                        @error('full_name')
                            <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-medium text-ink">Email</label>
                        <input id="email" name="email" type="email" required maxlength="100"
                               value="{{ old('email', $user->email) }}"
                               autocomplete="email"
                               class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                        @error('email')
                            <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="study_program" class="block text-sm font-medium text-ink">
                            Program studi {{ $user->isAdmin() ? '(opsional)' : '' }}
                        </label>
                        <input id="study_program" name="study_program" type="text"
                               @required($user->isUser())
                               maxlength="100"
                               value="{{ old('study_program', $user->study_program) }}"
                               class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                        @error('study_program')
                            <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                            Simpan profil
                        </button>
                    </div>
                </form>
            </section>

            {{-- Form ubah password --}}
            <section class="lg:col-span-5">
                <form action="{{ route('profile.password') }}" method="POST" class="space-y-5 rounded-lg border border-line bg-surface p-6 sm:p-8">
                    @csrf
                    @method('PUT')

                    <div class="space-y-1">
                        <h2 class="text-base font-semibold text-ink">Ubah password</h2>
                        <p class="text-xs text-muted">Gunakan minimal 8 karakter yang berbeda dari password sebelumnya.</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="current_password" class="block text-sm font-medium text-ink">Password saat ini</label>
                        <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                               class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                        @error('current_password')
                            <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-medium text-ink">Password baru</label>
                        <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                               class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block text-sm font-medium text-ink">Konfirmasi password baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"
                               class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                    </div>

                    @error('password')
                        <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                    @enderror

                    <div class="pt-1">
                        <button type="submit" class="w-full rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                            Perbarui password
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection