@extends('layouts.app')

@section('title', $event ? 'Ubah Event' : 'Tambah Event')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('admin.events.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke kelola event
        </a>

        <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink">
            {{ $event ? 'Ubah event' : 'Tambah event baru' }}
        </h1>

        <form action="{{ $event ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST" class="mt-6 space-y-5 rounded-lg border border-line bg-surface p-6 sm:p-8">
            @csrf
            @if ($event)
                @method('PUT')
            @endif

            <div class="space-y-1.5">
                <label for="title" class="block text-sm font-medium text-ink">Judul event</label>
                <input id="title" name="title" type="text" required maxlength="200" value="{{ old('title', $event?->title) }}"
                       placeholder="Contoh: Seminar Nasional Teknologi Informasi"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                @error('title') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="orkemas_id" class="block text-sm font-medium text-ink">Penyelenggara (opsional)</label>
                    <select id="orkemas_id" name="orkemas_id" class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                        <option value="">Fakultas (umum)</option>
                        @foreach ($orkemasList as $org)
                            <option value="{{ $org->id }}" @selected((string) old('orkemas_id', $event?->orkemas_id) === (string) $org->id)>
                                {{ $org->abbreviation }}{{ $org->is_active ? '' : ' (Nonaktif)' }}
                            </option>
                        @endforeach
                    </select>
                    @error('orkemas_id') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="event_date" class="block text-sm font-medium text-ink">Tanggal dan waktu (WITA)</label>
                    <input id="event_date" name="event_date" type="datetime-local" required
                           value="{{ old('event_date', $event?->event_date?->format('Y-m-d\TH:i')) }}"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm tabular-nums text-ink focus:border-accent focus:outline-none">
                    @error('event_date') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="location" class="block text-sm font-medium text-ink">Lokasi</label>
                <input id="location" name="location" type="text" required maxlength="150" value="{{ old('location', $event?->location) }}"
                       placeholder="Contoh: Auditorium Gedung A"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                @error('location') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="quota" class="block text-sm font-medium text-ink">Kuota peserta</label>
                    <input id="quota" name="quota" type="number" required min="{{ max(1, $confirmedCount) }}" step="1"
                           value="{{ old('quota', $event?->quota ?? 50) }}"
                           class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm tabular-nums text-ink focus:border-accent focus:outline-none">
                    @if ($event && $confirmedCount > 0)
                        <p class="text-xs tabular-nums text-muted">Minimal {{ $confirmedCount }} (jumlah pendaftar sudah dikonfirmasi).</p>
                    @endif
                    @error('quota') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="status" class="block text-sm font-medium text-ink">Status</label>
                    <select id="status" name="status" required class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                        @foreach ($statuses as $st)
                            <option value="{{ $st->value }}" @selected(old('status', $event?->status?->value ?? 'PUBLISHED') === $st->value)>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="description" class="block text-sm font-medium text-ink">Deskripsi (opsional)</label>
                <textarea id="description" name="description" rows="5" maxlength="10000"
                          placeholder="Tuliskan deskripsi, persyaratan peserta, atau agenda kegiatan."
                          class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm leading-relaxed text-ink focus:border-accent focus:outline-none">{{ old('description', $event?->description) }}</textarea>
                @error('description') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 border-t border-line pt-5">
                <button type="submit" class="rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                    {{ $event ? 'Simpan perubahan' : 'Simpan event' }}
                </button>
                <a href="{{ route('admin.events.index') }}" class="rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-medium text-ink hover:bg-subtle">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection