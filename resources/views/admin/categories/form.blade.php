@extends('layouts.app')

@section('title', $category ? 'Ubah Kategori' : 'Tambah Kategori')

@section('content')
    <div class="mx-auto max-w-xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('admin.categories.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke kelola kategori
        </a>

        <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink">
            {{ $category ? 'Ubah kategori: ' . $category->name : 'Tambah kategori baru' }}
        </h1>

        <form action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" class="mt-6 space-y-5 rounded-lg border border-line bg-surface p-6 sm:p-8">
            @csrf
            @if ($category)
                @method('PUT')
            @endif

            <div class="space-y-1.5">
                <label for="name" class="block text-sm font-medium text-ink">Nama kategori</label>
                <input id="name" name="name" type="text" required maxlength="100" value="{{ old('name', $category?->name) }}"
                       placeholder="Contoh: Beasiswa"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                @error('name') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="slug" class="block text-sm font-medium text-ink">Slug (opsional)</label>
                <input id="slug" name="slug" type="text" maxlength="100" value="{{ old('slug', $category?->slug) }}"
                       placeholder="Dibuat otomatis dari nama bila dikosongkan"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                @error('slug') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 border-t border-line pt-5">
                <button type="submit" class="rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                    {{ $category ? 'Simpan perubahan' : 'Simpan kategori' }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-medium text-ink hover:bg-subtle">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection