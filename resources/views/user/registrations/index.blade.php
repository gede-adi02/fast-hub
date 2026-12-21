@extends('layouts.app')

@section('title', 'Riwayat Pendaftaran Event')

@section('content')
    @php
        use App\Enums\RegistrationStatus;
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="space-y-1.5">
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Pendaftaran event</h1>
            <p class="text-sm text-muted">Pantau status verifikasi, batalkan pendaftaran sebelum event dimulai, atau ajukan ulang pendaftaran yang dibatalkan.</p>
        </header>

        @include('user.partials.nav')

        {{-- Filter status --}}
        <nav aria-label="Filter status pendaftaran" class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('user.events.index') }}"
               class="rounded-md px-3.5 py-1.5 text-sm font-medium transition-colors {{ ! $selectedStatus ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                Semua
            </a>
            @foreach ($statuses as $status)
                <a href="{{ route('user.events.index', ['status' => $status->value]) }}"
                   class="rounded-md px-3.5 py-1.5 text-sm font-medium transition-colors {{ $selectedStatus === $status ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                    {{ $status->label() }}
                </a>
            @endforeach
        </nav>

        @if ($registrations->isEmpty())
            <div class="mt-8 rounded-md border border-line bg-surface p-8 text-center">
                <p class="text-sm font-medium text-ink">Belum ada riwayat pendaftaran.</p>
                <p class="mt-1 text-sm text-muted">
                    {{ $selectedStatus ? 'Tidak ada pendaftaran dengan status yang dipilih.' : 'Mulai dengan memilih kegiatan pada katalog event.' }}
                </p>
                @if ($selectedStatus)
                    <a href="{{ route('user.events.index') }}" class="mt-4 inline-flex rounded-md border border-line px-4 py-2 text-sm font-medium text-ink hover:bg-subtle">
                        Tampilkan semua
                    </a>
                @else
                    <a href="{{ route('events.index') }}" class="mt-4 inline-flex rounded-md bg-accent px-4 py-2 text-sm font-semibold text-accent-ink hover:bg-accent-hover">
                        Jelajahi katalog event
                    </a>
                @endif
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-md border border-line bg-surface">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-subtle text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-4 py-3">Event</th>
                            <th class="hidden px-4 py-3 md:table-cell">Jadwal</th>
                            <th class="hidden px-4 py-3 lg:table-cell">Diajukan</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($registrations as $registration)
                            @php
                                $event = $registration->event;
                                $canCancel = $registration->canBeCancelled();
                                $canReregister = $registration->status === RegistrationStatus::CANCELLED
                                    && $event->isOpenForRegistration();
                            @endphp
                            <tr>
                                <td class="px-4 py-4 align-top">
                                    <a href="{{ route('events.show', $event) }}" class="font-semibold text-ink hover:text-accent">
                                        {{ $event->title }}
                                    </a>
                                    <p class="mt-0.5 text-xs text-muted">{{ $event->orkemas?->abbreviation ?? 'Fakultas' }}</p>
                                    <p class="mt-1 text-xs tabular-nums text-muted md:hidden">
                                        {{ $event->event_date->translatedFormat('d M Y, H:i') }} WITA
                                    </p>
                                </td>
                                <td class="hidden px-4 py-4 align-top text-xs tabular-nums text-muted md:table-cell">
                                    <span class="block text-ink">{{ $event->event_date->translatedFormat('d M Y, H:i') }} WITA</span>
                                    <span class="mt-0.5 block">{{ $event->location }}</span>
                                </td>
                                <td class="hidden px-4 py-4 align-top text-xs tabular-nums text-muted lg:table-cell">
                                    {{ $registration->registered_at?->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="px-4 py-4 align-top">
                                    @include('partials.status-badge', ['status' => $registration->status])
                                </td>
                                <td class="px-4 py-4 text-right align-top">
                                    @if ($canCancel)
                                        <form
                                            action="{{ route('user.events.cancel', $registration) }}"
                                            method="POST"
                                            data-confirm-title="Batalkan pendaftaran event?"
                                            data-confirm-message="Pendaftaran Anda pada {{ $event->title }} akan diubah menjadi Dibatalkan. Anda masih dapat mendaftar ulang selama event belum dimulai dan kuota masih tersedia."
                                            data-confirm-label="Ya, batalkan"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-md border border-line bg-surface px-3 py-1.5 text-xs font-medium text-rose-700 transition-colors hover:border-rose-300 hover:bg-rose-50 dark:text-rose-400 dark:hover:border-rose-800 dark:hover:bg-rose-950/50">
                                                Batalkan
                                            </button>
                                        </form>
                                    @elseif ($canReregister)
                                        <form action="{{ route('user.events.register', $event) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-accent px-3 py-1.5 text-xs font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                                                Daftar ulang
                                            </button>
                                        </form>
                                    @elseif ($registration->status === RegistrationStatus::REJECTED)
                                        <span class="text-xs text-muted">Tidak dapat diajukan ulang</span>
                                    @else
                                        <a href="{{ route('events.show', $event) }}" class="text-xs font-medium text-accent hover:underline">
                                            Lihat detail
                                        </a>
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