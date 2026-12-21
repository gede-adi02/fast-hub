@extends('layouts.app')

@section('title', 'Pendaftar Event')

@section('content')
    @php
        use App\Enums\EventStatus;
        use App\Enums\RegistrationStatus;

        $confirmed = (int) ($event->confirmed_registrations_count ?? 0);
        $available = $event->available_seats;
        $fillPercent = $event->quota > 0 ? min(100, (int) round(($confirmed / $event->quota) * 100)) : 0;
        $totalRegistrations = (int) $statusCounts->sum();
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('admin.events.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke kelola event
        </a>

        <div class="mt-4 flex flex-col gap-4 border-b border-line pb-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">{{ $event->title }}</h1>
                    @include('partials.status-badge', ['status' => $event->status])
                </div>
                <p class="text-sm tabular-nums text-muted">
                    {{ $event->orkemas?->abbreviation ?? 'Fakultas' }}
                    <span class="mx-1.5">|</span>
                    {{ $event->event_date->translatedFormat('d F Y, H:i') }} WITA
                    <span class="mx-1.5">|</span>
                    {{ $event->location }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.events.edit', $event) }}" class="rounded-md border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-subtle">
                    Ubah event
                </a>
                @if ($event->status === EventStatus::PUBLISHED)
                    <a href="{{ route('events.show', $event) }}" class="rounded-md border border-line bg-surface px-4 py-2 text-sm font-medium text-muted transition-colors hover:text-ink">
                        Lihat halaman publik
                    </a>
                @endif
            </div>
        </div>

        {{-- Ringkasan kuota --}}
        <section class="mt-6 rounded-md border border-line bg-surface p-5">
            <div class="flex flex-wrap items-baseline justify-between gap-2 text-sm">
                <span class="font-semibold text-ink">Kapasitas terkonfirmasi</span>
                <span class="tabular-nums text-muted">
                    <span class="font-semibold text-ink">{{ $confirmed }}</span> / {{ $event->quota }} peserta
                    ({{ $available > 0 ? 'sisa ' . $available . ' kursi' : 'kuota penuh' }})
                </span>
            </div>
            <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-subtle">
                <div class="h-full rounded-full {{ $available > 0 ? 'bg-accent' : 'bg-rose-600 dark:bg-rose-400' }}" style="width: {{ $fillPercent }}%"></div>
            </div>
        </section>

        {{-- Filter status pendaftar --}}
        <nav aria-label="Filter status pendaftar" class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('admin.events.registrations', $event) }}"
               class="rounded-md px-3.5 py-1.5 text-sm font-medium tabular-nums transition-colors {{ ! $selectedStatus ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                Semua ({{ $totalRegistrations }})
            </a>
            @foreach ($statuses as $status)
                <a href="{{ route('admin.events.registrations', [$event, 'status' => $status->value]) }}"
                   class="rounded-md px-3.5 py-1.5 text-sm font-medium tabular-nums transition-colors {{ $selectedStatus === $status ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                    {{ $status->label() }} ({{ (int) $statusCounts->get($status->value, 0) }})
                </a>
            @endforeach
        </nav>

        @if ($registrations->isEmpty())
            <div class="mt-6 rounded-md border border-line bg-surface p-8 text-center">
                <p class="text-sm text-muted">Belum ada pendaftar untuk filter status ini.</p>
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-md border border-line bg-surface">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-subtle text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-4 py-3">Mahasiswa</th>
                            <th class="hidden px-4 py-3 md:table-cell">Program studi</th>
                            <th class="hidden px-4 py-3 sm:table-cell">Waktu daftar</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($registrations as $registration)
                            <tr>
                                <td class="px-4 py-3.5 align-top">
                                    <p class="font-medium text-ink">{{ $registration->user->full_name }}</p>
                                    <p class="text-xs text-muted">
                                        <span class="tabular-nums">{{ $registration->user->nim }}</span> — {{ $registration->user->email }}
                                    </p>
                                </td>
                                <td class="hidden px-4 py-3.5 align-top text-muted md:table-cell">
                                    {{ $registration->user->study_program }}
                                </td>
                                <td class="hidden px-4 py-3.5 align-top text-xs tabular-nums text-muted sm:table-cell">
                                    {{ $registration->registered_at?->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="px-4 py-3.5 align-top">
                                    @include('partials.status-badge', ['status' => $registration->status])
                                </td>
                                <td class="px-4 py-3.5 text-right align-top whitespace-nowrap">
                                    @if ($registration->status === RegistrationStatus::PENDING)
                                        <div class="inline-flex items-center gap-2">
                                            <form action="{{ route('admin.events.registrations.approve', [$event, $registration]) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    @disabled($available <= 0)
                                                    title="{{ $available <= 0 ? 'Kuota event sudah penuh' : 'Setujui pendaftaran' }}"
                                                    class="rounded-md bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-45 dark:bg-emerald-500 dark:hover:bg-emerald-400"
                                                >
                                                    Setujui
                                                </button>
                                            </form>

                                            <form
                                                action="{{ route('admin.events.registrations.reject', [$event, $registration]) }}"
                                                method="POST"
                                                class="inline"
                                                data-confirm-title="Tolak pendaftaran?"
                                                data-confirm-message="Pendaftaran {{ $registration->user->full_name }} akan berstatus Ditolak secara permanen dan mahasiswa tidak dapat mendaftar ulang pada event ini."
                                                data-confirm-label="Ya, tolak"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-md border border-line bg-surface px-3 py-1.5 text-xs font-medium text-rose-700 transition-colors hover:border-rose-300 hover:bg-rose-50 dark:text-rose-400 dark:hover:border-rose-800 dark:hover:bg-rose-950/50">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-muted">Sudah diproses</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $registrations->links() }}
            </div>
        @endif
    </div>

    @include('partials.confirm-dialog')
@endsection