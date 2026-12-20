@extends('layouts.app')

@section('title', 'Ubah Anggota Orkemas')

@section('content')
    <div class="mx-auto max-w-xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('admin.orkemas.show', $orkemas) }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke anggota {{ $orkemas->abbreviation }}
        </a>

        <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink">Ubah data anggota</h1>
        <p class="mt-1 text-sm text-muted">
            {{ $member->user->full_name }} (<span class="tabular-nums">{{ $member->user->nim }}</span>) di {{ $orkemas->abbreviation }}
        </p>

        <form action="{{ route('admin.orkemas.members.update', [$orkemas, $member]) }}" method="POST" class="mt-6 space-y-5 rounded-lg border border-line bg-surface p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="space-y-1.5">
                <label for="position" class="block text-sm font-medium text-ink">Jabatan</label>
                <input id="position" name="position" type="text" required maxlength="100" value="{{ old('position', $member->position) }}"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                @error('position') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="period_year" class="block text-sm font-medium text-ink">Periode</label>
                <input id="period_year" name="period_year" type="text" required maxlength="20" value="{{ old('period_year', $member->period_year) }}"
                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm tabular-nums text-ink focus:border-accent focus:outline-none">
                @error('period_year') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="status" class="block text-sm font-medium text-ink">Status</label>
                <select id="status" name="status" required class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                    @foreach ($memberStatuses as $st)
                        <option value="{{ $st->value }}" @selected(old('status', $member->status->value) === $st->value)>{{ $st->label() }}</option>
                    @endforeach
                </select>
                @error('status') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 border-t border-line pt-5">
                <button type="submit" class="rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                    Simpan perubahan
                </button>
                <a href="{{ route('admin.orkemas.show', $orkemas) }}" class="rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-medium text-ink hover:bg-subtle">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection