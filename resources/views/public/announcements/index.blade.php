@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 border-b border-line pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl space-y-1.5">
                <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Pengumuman</h1>
                <p class="text-sm text-muted">Informasi resmi tingkat fakultas dan Orkemas yang telah dipublikasikan.</p>
            </div>

            <form action="{{ route('announcements.index') }}" method="GET" class="flex items-center gap-2">
                @if ($selectedCategory)
                    <input type="hidden" name="category" value="{{ $selectedCategory->slug }}">
                @endif
                <label for="search-announcement" class="sr-only">Cari pengumuman</label>
                <input
                    id="search-announcement"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul atau isi"
                    class="w-full rounded-md border border-line bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none sm:w-56"
                >
                <button type="submit" class="rounded-md bg-subtle px-3.5 py-2 text-sm font-medium text-ink transition-colors hover:bg-line">
                    Cari
                </button>
            </form>
        </div>

        {{-- Filter Kategori --}}
        <nav aria-label="Filter kategori pengumuman" class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('announcements.index', array_filter(['q' => $search])) }}"
               class="rounded-md px-3.5 py-1.5 text-sm font-medium transition-colors {{ $selectedSlug === '' ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                Semua kategori
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('announcements.index', array_filter(['category' => $category->slug, 'q' => $search])) }}"
                   class="rounded-md px-3.5 py-1.5 text-sm font-medium transition-colors {{ $selectedCategory?->id === $category->id ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </nav>

        {{-- Daftar Pengumuman --}}
        <div class="mt-8 max-w-4xl">
            @if ($announcements->isEmpty())
                <div class="rounded-md border border-line bg-surface p-8 text-center">
                    <p class="text-sm font-medium text-ink">Pengumuman tidak ditemukan.</p>
                    <p class="mt-1 text-sm text-muted">Belum ada pengumuman yang cocok dengan filter atau pencarian saat ini.</p>
                    @if ($selectedSlug !== '' || $search !== '')
                        <a href="{{ route('announcements.index') }}" class="mt-4 inline-flex rounded-md border border-line px-4 py-2 text-sm font-medium text-ink hover:bg-subtle">
                            Kosongkan filter
                        </a>
                    @endif
                </div>
            @else
                <ul class="divide-y divide-line border-t border-b border-line">
                    @foreach ($announcements as $announcement)
                        <li class="py-5">
                            <a href="{{ route('announcements.show', $announcement) }}" class="group block space-y-2">
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                    <span class="rounded bg-subtle px-2 py-0.5 font-medium text-ink">
                                        {{ $announcement->category->name }}
                                    </span>
                                    <span>{{ $announcement->orkemas?->abbreviation ?? 'Fakultas' }}</span>
                                    <time datetime="{{ $announcement->published_at?->toDateString() }}" class="tabular-nums">
                                        {{ $announcement->published_at?->translatedFormat('d F Y') }}
                                    </time>
                                </div>
                                <h2 class="text-lg font-semibold leading-snug text-ink group-hover:text-accent">
                                    {{ $announcement->title }}
                                </h2>
                                <p class="line-clamp-2 text-sm leading-relaxed text-muted">
                                    {{ \Illuminate\Support\Str::limit($announcement->content, 190) }}
                                </p>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-6">
                    {{ $announcements->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection