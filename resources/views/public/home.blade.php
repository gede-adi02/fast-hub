@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        {{-- Masthead ringkas --}}
        <section class="max-w-3xl pb-10 border-b border-line">
            <h1 class="text-3xl font-bold leading-tight tracking-tight text-ink sm:text-4xl">
                Informasi resmi dan kegiatan organisasi mahasiswa FAST dalam satu tempat.
            </h1>
            <p class="mt-3 text-base leading-relaxed text-muted">
                Akses pengumuman fakultas, direktori pengurus BEM, BPM, HMJ, dan UKM, serta jadwal kegiatan yang sedang dibuka.
            </p>
        </section>

        {{-- Dua kolom hidup: Pengumuman & Agenda Event --}}
        <div class="mt-10 grid gap-12 lg:grid-cols-12">
            {{-- Kolom Pengumuman --}}
            <section class="lg:col-span-7">
                <div class="flex items-baseline justify-between border-b border-line pb-3">
                    <h2 class="text-lg font-semibold tracking-tight text-ink">Pengumuman terbaru</h2>
                    <a href="{{ route('announcements.index') }}" class="text-sm font-medium text-accent hover:underline">
                        Semua pengumuman
                    </a>
                </div>

                @if ($latestAnnouncements->isEmpty())
                    <p class="py-8 text-sm text-muted">Belum ada pengumuman yang dipublikasikan.</p>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($latestAnnouncements as $announcement)
                            <li class="py-4">
                                <a href="{{ route('announcements.show', $announcement) }}" class="group block space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                        <span class="rounded bg-subtle px-2 py-0.5 font-medium text-ink">
                                            {{ $announcement->category->name }}
                                        </span>
                                        <span>{{ $announcement->orkemas?->abbreviation ?? 'Fakultas' }}</span>
                                        <time datetime="{{ $announcement->published_at?->toDateString() }}" class="tabular-nums">
                                            {{ $announcement->published_at?->translatedFormat('d M Y') }}
                                        </time>
                                    </div>
                                    <h3 class="text-base font-semibold leading-snug text-ink group-hover:text-accent">
                                        {{ $announcement->title }}
                                    </h3>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Kolom Event --}}
            <section class="lg:col-span-5">
                <div class="flex items-baseline justify-between border-b border-line pb-3">
                    <h2 class="text-lg font-semibold tracking-tight text-ink">Agenda event terdekat</h2>
                    <a href="{{ route('events.index') }}" class="text-sm font-medium text-accent hover:underline">
                        Lihat katalog
                    </a>
                </div>

                @if ($upcomingEvents->isEmpty())
                    <p class="py-8 text-sm text-muted">Belum ada event mendatang yang dibuka saat ini.</p>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($upcomingEvents as $event)
                            @php
                                $available = $event->available_seats;
                                $confirmed = (int) ($event->confirmed_registrations_count ?? 0);
                                $fillPercent = $event->quota > 0 ? min(100, (int) round(($confirmed / $event->quota) * 100)) : 0;
                            @endphp
                            <li class="py-4">
                                <a href="{{ route('events.show', $event) }}" class="group flex items-start gap-4">
                                    <div class="flex w-14 shrink-0 flex-col items-center rounded-md border border-line bg-surface py-2 text-center">
                                        <span class="text-lg font-bold leading-none tabular-nums text-ink">
                                            {{ $event->event_date->format('d') }}
                                        </span>
                                        <span class="mt-1 text-xs font-medium text-muted">
                                            {{ $event->event_date->translatedFormat('M') }}
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1 space-y-1.5">
                                        <h3 class="text-sm font-semibold leading-snug text-ink group-hover:text-accent">
                                            {{ $event->title }}
                                        </h3>
                                        <p class="text-xs text-muted">
                                            {{ $event->location }}
                                        </p>
                                        <div class="pt-1 space-y-1">
                                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-subtle">
                                                <div class="h-full rounded-full {{ $available > 0 ? 'bg-accent' : 'bg-rose-600 dark:bg-rose-400' }}" style="width: {{ $fillPercent }}%"></div>
                                            </div>
                                            <p class="text-xs tabular-nums {{ $available > 0 ? 'text-muted' : 'font-medium text-rose-700 dark:text-rose-400' }}">
                                                {{ $available > 0 ? $available . ' kursi tersisa dari ' . $event->quota : 'Kuota penuh' }}
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        {{-- Indeks Direktori Orkemas --}}
        <section class="mt-14 border-t border-line pt-10">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-baseline sm:justify-between">
                <h2 class="text-lg font-semibold tracking-tight text-ink">Direktori Orkemas</h2>
                <a href="{{ route('orkemas.index') }}" class="text-sm font-medium text-accent hover:underline">
                    Jelajahi semua organisasi
                </a>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    'BEM' => 'Badan Eksekutif Mahasiswa tingkat fakultas.',
                    'BPM' => 'Lembaga legislatif dan pengawasan mahasiswa.',
                    'HMJ' => 'Himpunan mahasiswa berbasis program studi.',
                    'UKM' => 'Unit kegiatan minat, bakat, dan riset.',
                ] as $typeKey => $desc)
                    <a href="{{ route('orkemas.index', ['type' => $typeKey]) }}"
                       class="flex flex-col justify-between rounded-md border border-line bg-surface p-5 transition-colors hover:border-accent/50">
                        <div>
                            <div class="flex items-baseline justify-between">
                                <span class="text-base font-bold text-ink">{{ $typeKey }}</span>
                                <span class="text-xs tabular-nums text-muted">{{ $orkemasCounts->get($typeKey, 0) }} aktif</span>
                            </div>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $desc }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@endsection