@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="space-y-1.5">
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Panel Admin</h1>
            <p class="text-sm text-muted">Ringkasan data FASTHub dan antrean item yang memerlukan verifikasi atau tanggapan.</p>
        </header>

        @include('admin.partials.nav')

        {{-- Indikator utama --}}
        <section aria-label="Ringkasan data" class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-md border border-line bg-surface p-5">
                <p class="text-xs font-medium text-muted">Orkemas aktif</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-ink">{{ $stats['orkemas_active'] }}</p>
                <p class="mt-1 text-xs tabular-nums text-muted">dari {{ $stats['orkemas_total'] }} terdaftar</p>
            </div>
            <div class="rounded-md border border-line bg-surface p-5">
                <p class="text-xs font-medium text-muted">Mahasiswa aktif</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-ink">{{ $stats['users_active'] }}</p>
                <p class="mt-1 text-xs tabular-nums text-muted">{{ $stats['admins_active'] }} admin aktif</p>
            </div>
            <div class="rounded-md border border-line bg-surface p-5">
                <p class="text-xs font-medium text-muted">Pendaftaran menunggu</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-ink">{{ $stats['registrations_pending'] }}</p>
                <p class="mt-1 text-xs tabular-nums text-muted">{{ $stats['events_upcoming'] }} event mendatang</p>
            </div>
            <div class="rounded-md border border-line bg-surface p-5">
                <p class="text-xs font-medium text-muted">Aspirasi belum selesai</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-ink">{{ $stats['aspirations_open'] }}</p>
                <p class="mt-1 text-xs tabular-nums text-muted">{{ $stats['announcements_draft'] }} draf pengumuman</p>
            </div>
        </section>

        {{-- Antrean terbaru --}}
        <div class="mt-10 grid gap-10 lg:grid-cols-12">
            <section class="lg:col-span-6">
                <div class="flex items-baseline justify-between border-b border-line pb-3">
                    <h2 class="text-lg font-semibold tracking-tight text-ink">Pendaftar event menunggu</h2>
                    @if (Route::has('admin.events.index'))
                        <a href="{{ route('admin.events.index') }}" class="text-sm font-medium text-accent hover:underline">
                            Kelola event
                        </a>
                    @endif
                </div>

                @if ($pendingRegistrations->isEmpty())
                    <p class="py-6 text-sm text-muted">Tidak ada pendaftaran yang menunggu verifikasi.</p>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($pendingRegistrations as $registration)
                            <li class="flex items-start justify-between gap-4 py-4">
                                <div class="min-w-0 space-y-0.5">
                                    <p class="text-sm font-semibold text-ink">{{ $registration->user->full_name }}</p>
                                    <p class="text-xs text-muted">{{ $registration->event->title }}</p>
                                    <p class="text-xs tabular-nums text-muted">
                                        Diajukan {{ $registration->registered_at?->translatedFormat('d M Y, H:i') }}
                                    </p>
                                </div>
                                @include('partials.status-badge', ['status' => $registration->status])
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="lg:col-span-6">
                <div class="flex items-baseline justify-between border-b border-line pb-3">
                    <h2 class="text-lg font-semibold tracking-tight text-ink">Aspirasi menunggu tinjauan</h2>
                    @if (Route::has('admin.aspirations.index'))
                        <a href="{{ route('admin.aspirations.index') }}" class="text-sm font-medium text-accent hover:underline">
                            Kelola aspirasi
                        </a>
                    @endif
                </div>

                @if ($pendingAspirations->isEmpty())
                    <p class="py-6 text-sm text-muted">Tidak ada aspirasi berstatus Menunggu.</p>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($pendingAspirations as $aspiration)
                            <li class="flex items-start justify-between gap-4 py-4">
                                <div class="min-w-0 space-y-0.5">
                                    <p class="text-sm font-semibold text-ink">{{ $aspiration->subject }}</p>
                                    <p class="text-xs text-muted">
                                        {{ $aspiration->user->full_name }} — tujuan {{ $aspiration->orkemas?->abbreviation ?? 'Fakultas' }}
                                    </p>
                                    <p class="text-xs tabular-nums text-muted">
                                        {{ $aspiration->created_at?->translatedFormat('d M Y, H:i') }}
                                    </p>
                                </div>
                                @include('partials.status-badge', ['status' => $aspiration->status])
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        {{-- Akses cepat pengelolaan --}}
        <section class="mt-12 border-t border-line pt-8">
            <h2 class="text-base font-semibold text-ink">Akses cepat</h2>
            <div class="mt-4 flex flex-wrap gap-2.5">
                <a href="{{ route('admin.orkemas.create') }}" class="rounded-md bg-accent px-4 py-2 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                    Tambah Orkemas
                </a>
                <a href="{{ route('admin.categories.create') }}" class="rounded-md border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-subtle">
                    Tambah kategori
                </a>
                <a href="{{ route('admin.users.create') }}" class="rounded-md border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-subtle">
                    Tambah akun mahasiswa
                </a>
                <a href="{{ route('admin.admins.create') }}" class="rounded-md border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-subtle">
                    Tambah akun Admin
                </a>
            </div>
        </section>
    </div>
@endsection