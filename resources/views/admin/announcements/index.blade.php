@extends('layouts.app')

@section('title', 'Kelola Pengumuman')

@section('content')
    @php
        use App\Enums\AnnouncementStatus;
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1.5">
                <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Kelola Pengumuman</h1>
                <p class="text-sm text-muted">Transisi status pengumuman berjalan satu arah: Draf ke Dipublikasikan lalu Diarsipkan.</p>
            </div>
            <a href="{{ route('admin.announcements.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-md bg-accent px-4 py-2 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                Tambah pengumuman
            </a>
        </div>

        @include('admin.partials.nav')

        <form action="{{ route('admin.announcements.index') }}" method="GET" class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau isi" aria-label="Cari pengumuman"
                   class="w-full rounded-md border border-line bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none sm:w-64">
            <select name="category_id" aria-label="Filter kategori" class="rounded-md border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-accent focus:outline-none">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($selectedCategoryId === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="status" aria-label="Filter status pengumuman" class="rounded-md border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-accent focus:outline-none">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($selectedStatus === $status)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-md bg-subtle px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-line">Terapkan</button>
                @if ($search !== '' || $selectedCategoryId || $selectedStatus)
                    <a href="{{ route('admin.announcements.index') }}" class="text-sm font-medium text-muted hover:text-ink">Reset</a>
                @endif
            </div>
        </form>

        @if ($announcements->isEmpty())
            <div class="mt-8 rounded-md border border-line bg-surface p-8 text-center">
                <p class="text-sm font-medium text-ink">Belum ada pengumuman yang cocok.</p>
                <p class="mt-1 text-sm text-muted">Buat pengumuman baru atau ubah filter pencarian di atas.</p>
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-md border border-line bg-surface">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-subtle text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-4 py-3">Judul & penerbit</th>
                            <th class="hidden px-4 py-3 md:table-cell">Kategori</th>
                            <th class="hidden px-4 py-3 lg:table-cell">Tanggal</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($announcements as $item)
                            <tr>
                                <td class="px-4 py-3.5 align-top">
                                    <p class="font-semibold text-ink">{{ $item->title }}</p>
                                    <p class="mt-0.5 text-xs text-muted">
                                        {{ $item->orkemas?->abbreviation ?? 'Fakultas' }}
                                        @if ($item->attachment_url)
                                            — memiliki lampiran
                                        @endif
                                    </p>
                                </td>
                                <td class="hidden px-4 py-3.5 align-top text-muted md:table-cell">
                                    {{ $item->category->name }}
                                </td>
                                <td class="hidden px-4 py-3.5 align-top text-xs tabular-nums text-muted lg:table-cell">
                                    @if ($item->published_at)
                                        <span class="block text-ink">{{ $item->published_at->translatedFormat('d M Y') }}</span>
                                        <span class="block">Publikasi</span>
                                    @else
                                        <span class="block text-ink">{{ $item->created_at?->translatedFormat('d M Y') }}</span>
                                        <span class="block">Dibuat</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 align-top">
                                    @include('partials.status-badge', ['status' => $item->status])
                                </td>
                                <td class="px-4 py-3.5 text-right align-top whitespace-nowrap">
                                    <div class="inline-flex items-center gap-3 text-xs font-medium">
                                        @if ($item->status === AnnouncementStatus::PUBLISHED)
                                            <a href="{{ route('announcements.show', $item) }}" class="text-muted hover:text-ink">Lihat</a>
                                        @endif

                                        <a href="{{ route('admin.announcements.edit', $item) }}" class="text-ink hover:text-accent">Ubah</a>

                                        @if ($item->status === AnnouncementStatus::DRAFT)
                                            <form action="{{ route('admin.announcements.publish', $item) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-accent hover:underline">Publikasikan</button>
                                            </form>
                                        @elseif ($item->status === AnnouncementStatus::PUBLISHED)
                                            <form
                                                action="{{ route('admin.announcements.archive', $item) }}"
                                                method="POST"
                                                class="inline"
                                                data-confirm-title="Arsipkan pengumuman?"
                                                data-confirm-message="Pengumuman yang diarsipkan akan disembunyikan dari halaman publik dan tidak dapat dipublikasikan kembali."
                                                data-confirm-label="Ya, arsipkan"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-amber-700 hover:underline dark:text-amber-400">Arsipkan</button>
                                            </form>
                                        @endif

                                        <form
                                            action="{{ route('admin.announcements.destroy', $item) }}"
                                            method="POST"
                                            class="inline"
                                            data-confirm-title="Hapus pengumuman?"
                                            data-confirm-message="Pengumuman {{ $item->title }} beserta lampirannya (bila ada) akan dihapus permanen."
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
                {{ $announcements->links() }}
            </div>
        @endif
    </div>

    @include('partials.confirm-dialog')
@endsection