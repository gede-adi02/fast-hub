@extends('layouts.app')

@section('title', 'Kelola Event')

@section('content')
    @php
        use App\Enums\EventStatus;
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1.5">
                <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Kelola Event</h1>
                <p class="text-sm text-muted">Atur jadwal, kuota, status buka/tutup event, serta verifikasi pendaftaran mahasiswa.</p>
            </div>
            <a href="{{ route('admin.events.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-md bg-accent px-4 py-2 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                Tambah event
            </a>
        </div>

        @include('admin.partials.nav')

        <form action="{{ route('admin.events.index') }}" method="GET" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau lokasi event" aria-label="Cari event"
                   class="w-full rounded-md border border-line bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none sm:w-64">
            <select name="status" aria-label="Filter status event" class="rounded-md border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-accent focus:outline-none">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($selectedStatus === $status)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-md bg-subtle px-4 py-2 text-sm font-medium text-ink hover:bg-line">Terapkan</button>
                @if ($search !== '' || $selectedStatus)
                    <a href="{{ route('admin.events.index') }}" class="text-sm font-medium text-muted hover:text-ink">Reset</a>
                @endif
            </div>
        </form>

        @if ($events->isEmpty())
            <div class="mt-8 rounded-md border border-line bg-surface p-8 text-center">
                <p class="text-sm font-medium text-ink">Belum ada event yang cocok.</p>
                <p class="mt-1 text-sm text-muted">Tambahkan event baru atau ubah filter pencarian di atas.</p>
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-md border border-line bg-surface">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-subtle text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-4 py-3">Event</th>
                            <th class="hidden px-4 py-3 md:table-cell">Jadwal</th>
                            <th class="px-4 py-3">Kuota</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($events as $event)
                            @php
                                $confirmed = (int) ($event->confirmed_registrations_count ?? 0);
                                $pending = (int) ($event->pending_registrations_count ?? 0);
                            @endphp
                            <tr>
                                <td class="px-4 py-3.5 align-top">
                                    <a href="{{ route('admin.events.registrations', $event) }}" class="font-semibold text-ink hover:text-accent">
                                        {{ $event->title }}
                                    </a>
                                    <p class="mt-0.5 text-xs text-muted">
                                        {{ $event->orkemas?->abbreviation ?? 'Fakultas' }} — {{ $event->location }}
                                    </p>
                                    @if ($pending > 0)
                                        <span class="mt-1.5 inline-block rounded border border-amber-200 bg-amber-50 px-1.5 py-0.5 text-[11px] font-medium tabular-nums text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/60 dark:text-amber-300">
                                            {{ $pending }} menunggu verifikasi
                                        </span>
                                    @endif
                                </td>
                                <td class="hidden px-4 py-3.5 align-top text-xs tabular-nums text-muted md:table-cell">
                                    <span class="block text-ink">{{ $event->event_date->translatedFormat('d M Y') }}</span>
                                    <span class="block">{{ $event->event_date->format('H:i') }} WITA</span>
                                </td>
                                <td class="px-4 py-3.5 align-top text-xs tabular-nums">
                                    <span class="font-medium text-ink">{{ $confirmed }} / {{ $event->quota }}</span>
                                    <span class="block text-muted">sisa {{ $event->available_seats }}</span>
                                </td>
                                <td class="px-4 py-3.5 align-top">
                                    @include('partials.status-badge', ['status' => $event->status])
                                </td>
                                <td class="px-4 py-3.5 text-right align-top whitespace-nowrap">
                                    <div class="inline-flex items-center gap-3 text-xs font-medium">
                                        <a href="{{ route('admin.events.registrations', $event) }}" class="text-accent hover:underline">
                                            Pendaftar ({{ $event->registrations_count }})
                                        </a>
                                        <a href="{{ route('admin.events.edit', $event) }}" class="text-ink hover:text-accent">Ubah</a>

                                        @if ($event->status === EventStatus::PUBLISHED)
                                            <form action="{{ route('admin.events.close', $event) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-amber-700 hover:underline dark:text-amber-400">Tutup</button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.events.reopen', $event) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-emerald-700 hover:underline dark:text-emerald-400">Buka</button>
                                            </form>
                                        @endif

                                        <form
                                            action="{{ route('admin.events.destroy', $event) }}"
                                            method="POST"
                                            class="inline"
                                            data-confirm-title="Hapus event?"
                                            data-confirm-message="Event {{ $event->title }} beserta seluruh {{ $event->registrations_count }} data pendaftarannya akan dihapus permanen."
                                            data-confirm-label="Ya, hapus"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-700 hover:underline dark:text-rose-400">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $events->links() }}
            </div>
        @endif
    </div>

    @include('partials.confirm-dialog')
@endsection