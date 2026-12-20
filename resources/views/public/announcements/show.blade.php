@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
    @php
        $attachmentHref = null;
        $attachmentName = null;
        if (filled($announcement->attachment_url)) {
            $url = trim($announcement->attachment_url);
            $attachmentName = basename(parse_url($url, PHP_URL_PATH) ?: $url);
            $attachmentHref = (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'))
                ? $url
                : route('announcements.attachment', $announcement);
        }
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('announcements.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke daftar pengumuman
        </a>

        <div class="mt-6 grid gap-12 lg:grid-cols-12">
            <article class="lg:col-span-8">
                <header class="border-b border-line pb-6">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-muted">
                        <a href="{{ route('announcements.index', ['category' => $announcement->category->slug]) }}"
                           class="rounded bg-subtle px-2.5 py-1 font-medium text-ink hover:text-accent">
                            {{ $announcement->category->name }}
                        </a>
                        <span>{{ $announcement->orkemas ? $announcement->orkemas->abbreviation : 'Fakultas Sains dan Teknologi' }}</span>
                        <time datetime="{{ $announcement->published_at?->toIso8601String() }}" class="tabular-nums">
                            {{ $announcement->published_at?->translatedFormat('d F Y, H:i') }}
                        </time>
                    </div>

                    <h1 class="mt-4 text-2xl font-bold leading-tight tracking-tight text-ink sm:text-3xl">
                        {{ $announcement->title }}
                    </h1>
                </header>

                <div class="mt-6 max-w-3xl whitespace-pre-line text-base leading-relaxed text-ink">
                    {{ $announcement->content }}
                </div>

                @if ($attachmentHref)
                    <div class="mt-8 flex items-center justify-between gap-4 rounded-md border border-line bg-surface p-4">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-ink">Lampiran pengumuman</p>
                            <p class="truncate text-xs text-muted">{{ $attachmentName }}</p>
                        </div>
                        <a href="{{ $attachmentHref }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="shrink-0 rounded-md bg-accent px-4 py-2 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                            Buka lampiran
                        </a>
                    </div>
                @endif
            </article>

            <aside class="lg:col-span-4">
                <h2 class="border-b border-line pb-3 text-base font-semibold text-ink">
                    Pengumuman lain di {{ $announcement->category->name }}
                </h2>

                @if ($relatedAnnouncements->isEmpty())
                    <p class="py-4 text-sm text-muted">Belum ada pengumuman lain dalam kategori ini.</p>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($relatedAnnouncements as $item)
                            <li class="py-4">
                                <a href="{{ route('announcements.show', $item) }}" class="group block space-y-1">
                                    <p class="text-sm font-medium leading-snug text-ink group-hover:text-accent">
                                        {{ $item->title }}
                                    </p>
                                    <time datetime="{{ $item->published_at?->toDateString() }}" class="block text-xs tabular-nums text-muted">
                                        {{ $item->published_at?->translatedFormat('d M Y') }}
                                    </time>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </aside>
        </div>
    </div>
@endsection