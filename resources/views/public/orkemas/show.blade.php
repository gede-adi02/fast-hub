@extends('layouts.app')

@section('title', $orkemas->abbreviation)

@section('content')
    @php
        $logoSrc = null;
        if (filled($orkemas->logo_url) && (str_starts_with($orkemas->logo_url, 'http://') || str_starts_with($orkemas->logo_url, 'https://'))) {
            $logoSrc = $orkemas->logo_url;
        } elseif (filled($orkemas->logo_url)) {
            $logoSrc = asset('storage/' . ltrim($orkemas->logo_url, '/'));
        }
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('orkemas.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke direktori Orkemas
        </a>

        {{-- Profil utama --}}
        <section class="mt-5 rounded-lg border border-line bg-surface p-6 sm:p-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start">
                @if ($logoSrc)
                    <img src="{{ $logoSrc }}" alt="Logo {{ $orkemas->abbreviation }}" class="h-16 w-16 shrink-0 rounded-md border border-line object-cover bg-canvas">
                @else
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-md bg-accent-soft text-sm font-bold text-accent">
                        {{ \Illuminate\Support\Str::limit($orkemas->abbreviation, 4, '') }}
                    </div>
                @endif

                <div class="min-w-0 flex-1 space-y-2">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">{{ $orkemas->abbreviation }}</h1>
                        <span class="rounded bg-subtle px-2.5 py-0.5 text-xs font-medium text-ink">
                            {{ $orkemas->type->value }}
                        </span>
                    </div>
                    <p class="text-base font-medium text-muted">{{ $orkemas->name }}</p>

                    @if ($orkemas->description)
                        <p class="max-w-3xl whitespace-pre-line pt-2 text-sm leading-relaxed text-ink">
                            {{ $orkemas->description }}
                        </p>
                    @endif

                    @if ($orkemas->contact_email)
                        <p class="pt-2 text-sm text-muted">
                            Kontak resmi:
                            <a href="mailto:{{ $orkemas->contact_email }}" class="font-medium text-accent hover:underline">
                                {{ $orkemas->contact_email }}
                            </a>
                        </p>
                    @endif
                </div>
            </div>
        </section>

        <div class="mt-10 grid gap-10 lg:grid-cols-12">
            {{-- Susunan pengurus per periode --}}
            <section class="lg:col-span-7">
                <h2 class="border-b border-line pb-3 text-lg font-semibold tracking-tight text-ink">
                    Pengurus aktif
                </h2>

                @if ($membersByPeriod->isEmpty())
                    <p class="py-6 text-sm text-muted">Belum ada data pengurus aktif untuk organisasi ini.</p>
                @else
                    <div class="mt-5 space-y-6">
                        @foreach ($membersByPeriod as $period => $members)
                            <div>
                                <h3 class="mb-3 text-sm font-semibold tabular-nums text-muted">
                                    Periode {{ $period }}
                                </h3>
                                <div class="overflow-hidden rounded-md border border-line bg-surface">
                                    <table class="w-full text-left text-sm">
                                        <thead class="border-b border-line bg-subtle text-xs font-semibold text-muted">
                                            <tr>
                                                <th class="px-4 py-2.5">Nama</th>
                                                <th class="px-4 py-2.5">Jabatan</th>
                                                <th class="hidden px-4 py-2.5 sm:table-cell">Program studi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-line">
                                            @foreach ($members as $member)
                                                <tr>
                                                    <td class="px-4 py-3 font-medium text-ink">{{ $member->user->full_name }}</td>
                                                    <td class="px-4 py-3 text-muted">{{ $member->position }}</td>
                                                    <td class="hidden px-4 py-3 text-muted sm:table-cell">{{ $member->user->study_program }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Pengumuman & Event terkait --}}
            <aside class="space-y-8 lg:col-span-5">
                <section>
                    <h2 class="border-b border-line pb-3 text-lg font-semibold tracking-tight text-ink">
                        Pengumuman terkait
                    </h2>
                    @if ($recentAnnouncements->isEmpty())
                        <p class="py-4 text-sm text-muted">Belum ada pengumuman dari {{ $orkemas->abbreviation }}.</p>
                    @else
                        <ul class="divide-y divide-line">
                            @foreach ($recentAnnouncements as $item)
                                <li class="py-3.5">
                                    <a href="{{ route('announcements.show', $item) }}" class="group block space-y-1">
                                        <span class="text-xs text-muted">{{ $item->category->name }}</span>
                                        <p class="text-sm font-medium text-ink group-hover:text-accent">{{ $item->title }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section>
                    <h2 class="border-b border-line pb-3 text-lg font-semibold tracking-tight text-ink">
                        Event mendatang
                    </h2>
                    @if ($upcomingEvents->isEmpty())
                        <p class="py-4 text-sm text-muted">Belum ada event mendatang dari {{ $orkemas->abbreviation }}.</p>
                    @else
                        <ul class="divide-y divide-line">
                            @foreach ($upcomingEvents as $event)
                                <li class="py-3.5">
                                    <a href="{{ route('events.show', $event) }}" class="group block space-y-1">
                                        <p class="text-sm font-medium text-ink group-hover:text-accent">{{ $event->title }}</p>
                                        <p class="text-xs tabular-nums text-muted">
                                            {{ $event->event_date->translatedFormat('d M Y, H:i') }} — sisa {{ $event->available_seats }} kursi
                                        </p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </aside>
        </div>
    </div>
@endsection