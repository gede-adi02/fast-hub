@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1.5">
                <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Kelola Kategori</h1>
                <p class="text-sm text-muted">Pengelompokan resmi untuk filter pengumuman publik.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-md bg-accent px-4 py-2 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                Tambah kategori
            </a>
        </div>

        @include('admin.partials.nav')

        @if ($categories->isEmpty())
            <div class="mt-8 rounded-md border border-line bg-surface p-8 text-center">
                <p class="text-sm text-muted">Belum ada kategori pengumuman.</p>
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-md border border-line bg-surface">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-subtle text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-4 py-3">Nama kategori</th>
                            <th class="px-4 py-3">Slug</th>
                            <th class="px-4 py-3">Pengumuman</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($categories as $category)
                            <tr>
                                <td class="px-4 py-3.5 font-medium text-ink">{{ $category->name }}</td>
                                <td class="px-4 py-3.5 text-muted">{{ $category->slug }}</td>
                                <td class="px-4 py-3.5 tabular-nums text-muted">{{ $category->announcements_count }}</td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-3 text-xs font-medium">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-ink hover:text-accent">Ubah</a>
                                        @if ($category->announcements_count > 0)
                                            <span class="text-muted" title="Masih digunakan pengumuman">Terpakai</span>
                                        @else
                                            <form
                                                action="{{ route('admin.categories.destroy', $category) }}"
                                                method="POST"
                                                class="inline"
                                                data-confirm-title="Hapus kategori?"
                                                data-confirm-message="Kategori {{ $category->name }} akan dihapus permanen."
                                                data-confirm-label="Ya, hapus"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-700 hover:underline dark:text-rose-400">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    @include('partials.confirm-dialog')
@endsection