@extends('layouts.app')

@section('title', 'Direktori Orkemas')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 border-b border-line pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl space-y-1.5">
                <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Direktori Orkemas</h1>
                <p class="text-sm text-muted">Pilih organisasi kemahasiswaan aktif untuk melihat profil dan susunan pengurus per periode.</p>
            </div>

            <form action="{{ route('orkemas.index') }}" method="GET" class="flex items-center gap-2">
                @if ($selectedType)
                    <input type="hidden" name="type" value="{{ $selectedType->value }}">
                @endif
                <label for="search-orkemas" class="sr-only">Cari Orkemas</label>
                <input
                    id="search-orkemas"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama atau singkatan"
                    class="w-full rounded-md border border-line bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none sm:w-56"
                >
                <button type="submit" class="rounded-md bg-subtle px-3.5 py-2 text-sm font-medium text-ink transition-colors hover:bg-line">
                    Cari
                </button>
            </form>
        </div>

        {{-- Filter tipe Orkemas --}}
        <nav aria-label="Filter jenis Orkemas" class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('orkemas.index', array_filter(['q' => $search])) }}"
               class="rounded-md px-3.5 py-1.5 text-sm font-medium transition-colors {{ ! $selectedType ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                Semua
            </a>
            @foreach ($types as $type)
                <a href="{{ route('orkemas.index', array_filter(['type' => $type->value, 'q' => $search])) }}"
                   class="rounded-md px-3.5 py-1.5 text-sm font-medium transition-colors {{ $selectedType === $type ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                    {{ $type->label() }}
                </a>
            @endforeach
        </nav>

        {{-- Daftar Orkemas --}}
        @if ($orkemasList->isEmpty())
            <div class="mt-10 rounded-md border border-line bg-surface p-8 text-center">
                <p class="text-sm font-medium text-ink">Orkemas tidak ditemukan.</p>
                <p class="mt-1 text-sm text-muted">Coba ubah filter jenis organisasi atau kata kunci pencarian.</p>
                <a href="{{ route('orkemas.index') }}" class="mt-4 inline-flex rounded-md border border-line px-4 py-2 text-sm font-medium text-ink hover:bg-subtle">
                    Kosongkan filter
                </a>
            </div>
        @else
            <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($orkemasList as $org)
                    @php
                        $logoSrc = null;
                        if (filled($org->logo_url) && (str_starts_with($org->logo_url, 'http://') || str_starts_with($org->logo_url, 'https://'))) {
                            $logoSrc = $org->logo_url;
                        } elseif (filled($org->logo_url)) {
                            $logoSrc = asset('storage/' . ltrim($org->logo_url, '/'));
                        }
                    @endphp
                    <a href="{{ route('orkemas.show', $org) }}"
                       class="group flex flex-col justify-between rounded-md border border-line bg-surface p-5 transition-colors hover:border-accent/50">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                @if ($logoSrc)
                                    <img src="{{ $logoSrc }}" alt="Logo {{ $org->abbreviation }}" class="h-11 w-11 rounded-md border border-line object-cover bg-canvas">
                                @else
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-accent-soft text-xs font-bold text-accent">
                                        {{ \Illuminate\Support\Str::limit($org->abbreviation, 4, '') }}
                                    </div>
                                @endif
                                <span class="rounded bg-subtle px-2 py-0.5 text-xs font-medium text-muted">
                                    {{ $org->type->value }}
                                </span>
                            </div>

                            <h2 class="mt-4 text-base font-semibold text-ink group-hover:text-accent">
                                {{ $org->abbreviation }}
                            </h2>
                            <p class="mt-0.5 text-sm font-medium text-muted">{{ $org->name }}</p>

                            @if ($org->description)
                                <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-muted">
                                    {{ $org->description }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-line pt-3 text-xs text-muted">
                            <span class="tabular-nums">{{ $org->active_members_count }} pengurus aktif</span>
                            <span class="font-medium text-ink group-hover:text-accent">Lihat profil</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection