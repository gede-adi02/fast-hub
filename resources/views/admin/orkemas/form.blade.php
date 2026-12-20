@extends('layouts.app')

@section('title', $orkemas ? 'Ubah Orkemas' : 'Tambah Orkemas')

@section('content')
    @php
        $logoSrc = null;
        if ($orkemas && filled($orkemas->logo_url)) {
            $logoSrc = (str_starts_with($orkemas->logo_url, 'http://') || str_starts_with($orkemas->logo_url, 'https://'))
                ? $orkemas->logo_url
                : asset('storage/' . ltrim($orkemas->logo_url, '/'));
        }
    @endphp

    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ $orkemas ? route('admin.orkemas.show', $orkemas) : route('admin.orkemas.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke daftar Orkemas
        </a>

        <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink">
            {{ $orkemas ? 'Ubah Orkemas: ' . $orkemas->abbreviation : 'Tambah Orkemas baru' }}
        </h1>

        <form
            action="{{ $orkemas ? route('admin.orkemas.update', $orkemas) : route('admin.orkemas.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="mt-6 space-y-5 rounded-lg border border-line bg-surface p-6 sm:p-8"
        >
            @csrf
            @if ($orkemas)
                @method('PUT')
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5 sm:col-span-2">
                    <label for="name" class="block text-sm font-medium text-ink">Nama lengkap Orkemas</label>
                    <input id="name" name="name" type="text" required maxlength="100" value="{{ old('name', $orkemas?->name) }}"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                    @error('name') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="abbreviation" class="block text-sm font-medium text-ink">Singkatan (unik)</label>
                    <input id="abbreviation" name="abbreviation" type="text" required maxlength="20" value="{{ old('abbreviation', $orkemas?->abbreviation) }}"
                           placeholder="Contoh: HMJ IF"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                    @error('abbreviation') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="type" class="block text-sm font-medium text-ink">Jenis</label>
                    <select id="type" name="type" required class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                        <option value="">Pilih jenis</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->value }}" @selected(old('type', $orkemas?->type?->value) === $type->value)>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('type') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="contact_email" class="block text-sm font-medium text-ink">Email kontak (opsional)</label>
                <input id="contact_email" name="contact_email" type="email" maxlength="100" value="{{ old('contact_email', $orkemas?->contact_email) }}"
                       placeholder="organisasi@fasthub.test"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                @error('contact_email') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="description" class="block text-sm font-medium text-ink">Deskripsi (opsional)</label>
                <textarea id="description" name="description" rows="4" maxlength="5000"
                          class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm leading-relaxed text-ink focus:border-accent focus:outline-none">{{ old('description', $orkemas?->description) }}</textarea>
                @error('description') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="logo" class="block text-sm font-medium text-ink">Logo (opsional, JPG/PNG/WebP maks. 2 MB)</label>
                @if ($logoSrc)
                    <div class="flex items-center gap-4 pb-1">
                        <img src="{{ $logoSrc }}" alt="Logo saat ini" class="h-14 w-14 rounded-md border border-line object-cover bg-canvas">
                        <label class="inline-flex items-center gap-2 text-xs text-muted">
                            <input type="checkbox" name="remove_logo" value="1" class="rounded border-line text-accent focus:ring-accent">
                            Hapus logo saat ini
                        </label>
                    </div>
                @endif
                <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-sm text-muted file:mr-4 file:rounded-md file:border-0 file:bg-subtle file:px-3.5 file:py-2 file:text-sm file:font-medium file:text-ink hover:file:bg-line">
                @error('logo') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="pt-1">
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex items-center gap-2.5 text-sm text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $orkemas ? $orkemas->is_active : true))
                           class="h-4 w-4 rounded border-line text-accent focus:ring-accent">
                    Tampilkan sebagai Orkemas aktif di direktori publik
                </label>
            </div>

            <div class="flex items-center gap-3 border-t border-line pt-5">
                <button type="submit" class="rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                    {{ $orkemas ? 'Simpan perubahan' : 'Simpan Orkemas' }}
                </button>
                <a href="{{ $orkemas ? route('admin.orkemas.show', $orkemas) : route('admin.orkemas.index') }}"
                   class="rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-medium text-ink transition-colors hover:bg-subtle">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection