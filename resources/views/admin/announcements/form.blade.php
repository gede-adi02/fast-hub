@extends('layouts.app')

@section('title', $announcement ? 'Ubah Pengumuman' : 'Tambah Pengumuman')

@section('content')
    @php
        $attachmentHref = null;
        $attachmentName = null;
        if ($announcement && filled($announcement->attachment_url)) {
            $url = trim($announcement->attachment_url);
            $attachmentName = basename(parse_url($url, PHP_URL_PATH) ?: $url);
            $attachmentHref = (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'))
                ? $url
                : route('announcements.attachment', $announcement);
        }
    @endphp

    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('admin.announcements.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke kelola pengumuman
        </a>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold tracking-tight text-ink">
                {{ $announcement ? 'Ubah pengumuman' : 'Tambah pengumuman baru' }}
            </h1>
            @if ($announcement)
                @include('partials.status-badge', ['status' => $announcement->status])
            @endif
        </div>

        <form
            action="{{ $announcement ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="mt-6 space-y-5 rounded-lg border border-line bg-surface p-6 sm:p-8"
        >
            @csrf
            @if ($announcement)
                @method('PUT')
            @endif

            <div class="space-y-1.5">
                <label for="title" class="block text-sm font-medium text-ink">Judul pengumuman</label>
                <input id="title" name="title" type="text" required maxlength="200" value="{{ old('title', $announcement?->title) }}"
                       placeholder="Contoh: Jadwal Pelaksanaan UTS Semester Ganjil"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                @error('title') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="category_id" class="block text-sm font-medium text-ink">Kategori</label>
                    <select id="category_id" name="category_id" required class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $announcement?->category_id) === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="orkemas_id" class="block text-sm font-medium text-ink">Penerbit / Orkemas (opsional)</label>
                    <select id="orkemas_id" name="orkemas_id" class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                        <option value="">Fakultas (umum)</option>
                        @foreach ($orkemasList as $org)
                            <option value="{{ $org->id }}" @selected((string) old('orkemas_id', $announcement?->orkemas_id) === (string) $org->id)>
                                {{ $org->abbreviation }}{{ $org->is_active ? '' : ' (Nonaktif)' }}
                            </option>
                        @endforeach
                    </select>
                    @error('orkemas_id') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="content" class="block text-sm font-medium text-ink">Isi pengumuman</label>
                <textarea id="content" name="content" rows="8" required maxlength="20000"
                          placeholder="Tuliskan isi pengumuman secara lengkap."
                          class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm leading-relaxed text-ink focus:border-accent focus:outline-none">{{ old('content', $announcement?->content) }}</textarea>
                @error('content') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="attachment" class="block text-sm font-medium text-ink">Lampiran (opsional, PDF/DOC/DOCX/Gambar maks. 5 MB)</label>
                @if ($attachmentHref)
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-md border border-line bg-canvas px-3.5 py-2.5 text-xs">
                        <a href="{{ $attachmentName }}" target="_blank" rel="noopener noreferrer" class="font-medium text-accent hover:underline">
                            {{ basename(parse_url($attachmentHref, PHP_URL_PATH) ?: $attachmentHref) }}
                        </a>
                        <label class="inline-flex items-center gap-2 text-muted">
                            <input type="checkbox" name="remove_attachment" value="1" class="rounded border-line text-accent focus:ring-accent">
                            Hapus lampiran saat ini
                        </label>
                    </div>
                @endif
                <input id="attachment" name="attachment" type="file" accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp"
                       class="block w-full text-sm text-muted file:mr-4 file:rounded-md file:border-0 file:bg-subtle file:px-3.5 file:py-2 file:text-sm file:font-medium file:text-ink hover:file:bg-line">
                @error('attachment') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            @if (! $announcement)
                <div class="space-y-1.5">
                    <label for="status" class="block text-sm font-medium text-ink">Status awal</label>
                    <select id="status" name="status" required class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                        <option value="DRAFT" @selected(old('status', 'DRAFT') === 'DRAFT')>Draf (simpan dulu tanpa ditampilkan ke publik)</option>
                        <option value="PUBLISHED" @selected(old('status') === 'PUBLISHED')>Dipublikasikan (langsung tampil ke publik)</option>
                    </select>
                    @error('status') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>
            @else
                <p class="rounded-md bg-subtle px-3.5 py-2.5 text-xs text-muted">
                    Status pengumuman diubah melalui tombol Publikasikan atau Arsipkan pada halaman daftar pengumuman.
                </p>
            @endif

            <div class="flex items-center gap-3 border-t border-line pt-5">
                <button type="submit" class="rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                    {{ $announcement ? 'Simpan perubahan' : 'Simpan pengumuman' }}
                </button>
                <a href="{{ route('admin.announcements.index') }}" class="rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-medium text-ink hover:bg-subtle">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection