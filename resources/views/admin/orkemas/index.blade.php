@extends('layouts.app')

@section('title', 'Kelola Orkemas')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1.5">
                <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Kelola Orkemas</h1>
                <p class="text-sm text-muted">Tambah, perbarui profil, dan kelola susunan pengurus setiap organisasi kemahasiswaan.</p>
            </div>
            <a href="{{ route('admin.orkemas.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-md bg-accent px-4 py-2 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                Tambah Orkemas
            </a>
        </div>

        @include('admin.partials.nav')

        {{-- Filter & pencarian --}}
        <form action="{{ route('admin.orkemas.index') }}" method="GET" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama atau singkatan"
                aria-label="Cari Orkemas"
                class="w-full rounded-md border border-line bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none sm:w-64"
            >
            <select name="type" aria-label="Filter jenis Orkemas" class="rounded-md border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-accent focus:outline-none">
                <option value="">Semua jenis</option>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected($selectedType === $type)>{{ $type->label() }}</option>
                @endforeach
            </select>
            <select name="status" aria-label="Filter status Orkemas" class="rounded-md border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-accent focus:outline-none">
                <option value="">Semua status</option>
                <option value="aktif" @selected($statusFilter === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($statusFilter === 'nonaktif')>Nonaktif</option>
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-md bg-subtle px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-line">
                    Terapkan
                </button>
                @if ($search !== '' || $selectedType || $statusFilter !== '')
                    <a href="{{ route('admin.orkemas.index') }}" class="text-sm font-medium text-muted hover:text-ink">Reset</a>
                @endif
            </div>
        </form>

        @if ($orkemasList->isEmpty())
            <div class="mt-8 rounded-md border border-line bg-surface p-8 text-center">
                <p class="text-sm font-medium text-ink">Belum ada Orkemas yang cocok.</p>
                <p class="mt-1 text-sm text-muted">Tambahkan Orkemas baru atau ubah filter pencarian.</p>
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-md border border-line bg-surface">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-subtle text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-4 py-3">Orkemas</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="hidden px-4 py-3 sm:table-cell">Anggota</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($orkemasList as $org)
                            @php
                                $logoSrc = null;
                                if (filled($org->logo_url) && (str_starts_with($org->logo_url, 'http://') || str_starts_with($org->logo_url, 'https://'))) {
                                    $logoSrc = $org->logo_url;
                                } elseif (filled($org->logo_url)) {
                                    $logoSrc = asset('storage/' . ltrim($org->logo_url, '/'));
                                }
                            @endphp
                            <tr>
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if ($logoSrc)
                                            <img src="{{ $logoSrc }}" alt="Logo {{ $org->abbreviation }}" class="h-9 w-9 shrink-0 rounded border border-line object-cover bg-canvas">
                                        @else
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-accent-soft text-[11px] font-bold text-accent">
                                                {{ \Illuminate\Support\Str::limit($org->abbreviation, 4, '') }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.orkemas.show', $org) }}" class="font-semibold text-ink hover:text-accent">
                                                {{ $org->abbreviation }}
                                            </a>
                                            <p class="truncate text-xs text-muted max-w-xs">{{ $org->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="rounded bg-subtle px-2 py-0.5 text-xs font-medium text-ink">{{ $org->type->value }}</span>
                                </td>
                                <td class="hidden px-4 py-3.5 tabular-nums text-muted sm:table-cell">
                                    {{ $org->members_count }}
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($org->is_active)
                                        <span class="rounded border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/60 dark:text-emerald-300">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded border border-line bg-subtle px-2 py-0.5 text-xs font-medium text-muted">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-3 text-xs font-medium">
                                        <a href="{{ route('admin.orkemas.show', $org) }}" class="text-accent hover:underline">Anggota</a>
                                        <a href="{{ route('admin.orkemas.edit', $org) }}" class="text-ink hover:text-accent">Ubah</a>
                                        <form
                                            action="{{ route('admin.orkemas.destroy', $org) }}"
                                            method="POST"
                                            class="inline"
                                            data-confirm-title="Hapus {{ $org->abbreviation }}?"
                                            data-confirm-message="{{ $org->members_count }} data anggota akan ikut terhapus. Relasi pada {{ $org->announcements_count }} pengumuman, {{ $org->events_count }} event, dan {{ $org->aspirations_count }} aspirasi akan dikosongkan menjadi Fakultas umum."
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
                {{ $orkemasList->links() }}
            </div>
        @endif
    </div>

    @include('partials.confirm-dialog')
@endsection