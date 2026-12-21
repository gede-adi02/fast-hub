@extends('layouts.app')

@section('title', 'Katalog Event')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="border-b border-line pb-6">
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Katalog Event</h1>
            <p class="mt-1.5 text-sm text-muted">Kegiatan tingkat fakultas dan Orkemas beserta ketersediaan kuota peserta.</p>
        </div>

        <nav aria-label="Filter waktu event" class="mt-6 flex flex-wrap gap-2">
            @foreach ([
                'semua' => 'Semua event',
                'mendatang' => 'Akan datang',
                'selesai' => 'Telah berlangsung',
            ] as $key => $label)
                <a href="{{ route('events.index', $key === 'semua' ? [] : ['waktu' => $key]) }}"
                   class="rounded-md px-3.5 py-1.5 text-sm font-medium transition-colors {{ $timeFilter === $key ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        @if ($events->isEmpty())
            <div class="mt-10 rounded-md border border-line bg-surface p-8 text-center">
                <p class="text-sm font-medium text-ink">Belum ada event tersedia.</p>
                <p class="mt-1 text-sm text-muted">Periksa kembali nanti atau ubah filter waktu di atas.</p>
            </div>
        @else
            <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($events as $event)
                    @php
                        $isUpcoming = $event->event_date->isFuture();
                        $available = $event->available_seats;
                        $confirmed = (int) ($event->confirmed_registrations_count ?? 0);
                        $fillPercent = $event->quota > 0 ? min(100, (int) round(($confirmed / $event->quota) * 100)) : 0;
                    @endphp
                    <a href="{{ route('events.show', $event) }}"
                       class="group flex flex-col justify-between rounded-md border border-line bg-surface p-5 transition-colors hover:border-accent/50">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <span class="text-xs font-medium text-muted">
                                    {{ $event->orkemas?->abbreviation ?? 'Fakultas' }}
                                </span>
                                @if (! $isUpcoming)
                                    <span class="rounded bg-subtle px-2 py-0.5 text-xs font-medium text-muted">
                                        Berlangsung
                                    </span>
                                @elseif ($available === 0)
                                    <span class="rounded bg-rose-50 px-2 py-0.5 text-xs font-medium text-rose-800 dark:bg-rose-950/60 dark:text-rose-300">
                                        Penuh
                                    </span>
                                @else
                                    <span class="rounded bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                        Tersedia
                                    </span>
                                @endif
                            </div>

                            <h2 class="mt-3 text-base font-semibold leading-snug text-ink group-hover:text-accent">
                                {{ $event->title }}
                            </h2>

                            <div class="mt-3 space-y-1 text-xs text-muted">
                                <p class="tabular-nums">{{ $event->event_date->translatedFormat('d F Y, H:i') }} WITA</p>
                                <p>{{ $event->location }}</p>
                            </div>
                        </div>

                        <div class="mt-5 border-t border-line pt-4 space-y-1.5">
                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-subtle">
                                <div class="h-full rounded-full {{ $available > 0 ? 'bg-accent' : 'bg-rose-600 dark:bg-rose-400' }}" style="width: {{ $fillPercent }}%"></div>
                            </div>
                            <div class="flex items-center justify-between text-xs tabular-nums">
                                <span class="text-muted">{{ $confirmed }} / {{ $event->quota }} terkonfirmasi</span>
                                <span class="font-medium {{ $available > 0 ? 'text-ink' : 'text-rose-700 dark:text-rose-400' }}">
                                    {{ $available > 0 ? 'Sisa ' . $available : 'Penuh' }}
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $events->links() }}
            </div>
        @endif
    </div>
@endsection