@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="space-y-1.5">
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">{{ $user->full_name }}</h1>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-muted">
                <span>{{ $user->study_program }}</span>
                <span class="tabular-nums">NIM {{ $user->nim }}</span>
            </div>
        </header>

        @include('user.partials.nav')

        {{-- Ringkasan angka --}}
        <section aria-label="Ringkasan aktivitas" class="mt-8 grid gap-4 sm:grid-cols-3">
            <div class="rounded-md border border-line bg-surface p-5">
                <p class="text-xs font-medium text-muted">Pendaftaran aktif</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-ink">{{ $activeRegistrationsCount }}</p>
            </div>
            <div class="rounded-md border border-line bg-surface p-5">
                <p class="text-xs font-medium text-muted">Kursi terkonfirmasi</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-ink">{{ $confirmedRegistrationsCount }}</p>
            </div>
            <div class="rounded-md border border-line bg-surface p-5">
                <p class="text-xs font-medium text-muted">Aspirasi belum selesai</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-ink">{{ $openAspirationsCount }}</p>
            </div>
        </section>

        {{-- Dua kolom aktivitas terbaru --}}
        <div class="mt-10 grid gap-10 lg:grid-cols-12">
            <section class="lg:col-span-7">
                <div class="flex items-baseline justify-between border-b border-line pb-3">
                    <h2 class="text-lg font-semibold tracking-tight text-ink">Pendaftaran event terbaru</h2>
                    <a href="{{ route('user.events.index') }}" class="text-sm font-medium text-accent hover:underline">
                        Lihat semua
                    </a>
                </div>

                @if ($recentRegistrations->isEmpty())
                    <div class="py-8 space-y-3">
                        <p class="text-sm text-muted">Anda belum pernah mendaftar event.</p>
                        <a href="{{ route('events.index') }}" class="inline-flex rounded-md bg-accent px-4 py-2 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                            Jelajahi katalog event
                        </a>
                    </div>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($recentRegistrations as $registration)
                            <li class="flex flex-col gap-2 py-4 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0 space-y-1">
                                    <a href="{{ route('events.show', $registration->event) }}" class="block text-sm font-semibold text-ink hover:text-accent">
                                        {{ $registration->event->title }}
                                    </a>
                                    <p class="text-xs tabular-nums text-muted">
                                        {{ $registration->event->orkemas?->abbreviation ?? 'Fakultas' }}
                                        <span class="mx-1.5">|</span>
                                        {{ $registration->event->event_date->translatedFormat('d M Y, H:i') }} WITA
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    @include('partials.status-badge', ['status' => $registration->status])
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="lg:col-span-5">
                <div class="flex items-baseline justify-between border-b border-line pb-3">
                    <h2 class="text-lg font-semibold tracking-tight text-ink">Aspirasi terbaru</h2>
                    <a href="{{ route('user.aspirations.index') }}" class="text-sm font-medium text-accent hover:underline">
                        Kirim aspirasi
                    </a>
                </div>

                @if ($recentAspirations->isEmpty())
                    <div class="py-8 space-y-3">
                        <p class="text-sm text-muted">Belum ada aspirasi yang Anda kirimkan.</p>
                        <a href="{{ route('user.aspirations.index') }}" class="inline-flex rounded-md border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-subtle">
                            Tulis aspirasi pertama
                        </a>
                    </div>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($recentAspirations as $aspiration)
                            <li class="space-y-1.5 py-4">
                                <div class="flex items-start justify-between gap-3">
                                    <span class="text-xs text-muted">{{ $aspiration->orkemas?->abbreviation ?? 'Fakultas' }}</span>
                                    @include('partials.status-badge', ['status' => $aspiration->status])
                                </div>
                                <a href="{{ route('user.aspirations.index') }}" class="block text-sm font-medium text-ink hover:text-accent">
                                    {{ $aspiration->subject }}
                                </a>
                                <time datetime="{{ $aspiration->created_at?->toDateString() }}" class="block text-xs tabular-nums text-muted">
                                    {{ $aspiration->created_at?->translatedFormat('d M Y') }}
                                </time>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        {{-- Keanggotaan Orkemas aktif (jika mahasiswa tercatat sebagai pengurus) --}}
        @if ($activeMemberships->isNotEmpty())
            <section class="mt-12 border-t border-line pt-8">
                <h2 class="text-lg font-semibold tracking-tight text-ink">Keanggotaan Orkemas aktif</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($activeMemberships as $membership)
                        <a href="{{ route('orkemas.show', $membership->orkemas) }}"
                           class="rounded-md border border-line bg-surface p-4 transition-colors hover:border-accent/50">
                            <p class="text-sm font-semibold text-ink">{{ $membership->orkemas->abbreviation }}</p>
                            <p class="mt-1 text-sm text-muted">{{ $membership->position }}</p>
                            <p class="mt-2 text-xs tabular-nums text-muted">Periode {{ $membership->period_year }}</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection