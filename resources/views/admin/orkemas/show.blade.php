@extends('layouts.app')

@section('title', 'Anggota ' . $orkemas->abbreviation)

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('admin.orkemas.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke kelola Orkemas
        </a>

        <div class="mt-4 flex flex-col gap-4 border-b border-line pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">{{ $orkemas->abbreviation }}</h1>
                    <span class="rounded bg-subtle px-2.5 py-0.5 text-xs font-medium text-ink">{{ $orkemas->type->value }}</span>
                    @if ($orkemas->is_active)
                        <span class="rounded border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/60 dark:text-emerald-300">Aktif</span>
                    @else
                        <span class="rounded border border-line bg-subtle px-2 py-0.5 text-xs font-medium text-muted">Nonaktif</span>
                    @endif
                </div>
                <p class="text-sm text-muted">{{ $orkemas->name }}</p>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.orkemas.edit', $orkemas) }}" class="rounded-md border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-subtle">
                    Ubah profil
                </a>
                @if ($orkemas->is_active)
                    <a href="{{ route('orkemas.show', $orkemas) }}" class="rounded-md border border-line bg-surface px-4 py-2 text-sm font-medium text-muted transition-colors hover:text-ink">
                        Lihat halaman publik
                    </a>
                @endif
            </div>
        </div>

        <div class="mt-8 grid gap-10 lg:grid-cols-12">
            {{-- Form tambah anggota --}}
            <section class="lg:col-span-4">
                <div class="rounded-lg border border-line bg-surface p-6 lg:sticky lg:top-24">
                    <h2 class="text-base font-semibold text-ink">Tambah anggota</h2>

                    @if ($activeUsers->isEmpty())
                        <p class="mt-4 text-sm text-muted">Belum ada akun mahasiswa aktif yang dapat dipilih.</p>
                    @else
                        <form action="{{ route('admin.orkemas.members.store', $orkemas) }}" method="POST" class="mt-5 space-y-4">
                            @csrf

                            <div class="space-y-1.5">
                                <label for="user_id" class="block text-sm font-medium text-ink">Mahasiswa</label>
                                <select id="user_id" name="user_id" required class="block w-full rounded-md border border-line bg-canvas px-3 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                                    <option value="">Pilih mahasiswa</option>
                                    @foreach ($activeUsers as $student)
                                        <option value="{{ $student->id }}" @selected((string) old('user_id') === (string) $student->id)>
                                            {{ $student->full_name }} ({{ $student->nim }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-1.5">
                                <label for="position" class="block text-sm font-medium text-ink">Jabatan</label>
                                <input id="position" name="position" type="text" required maxlength="100" value="{{ old('position') }}"
                                       placeholder="Contoh: Ketua, Sekretaris, Anggota Divisi"
                                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                                @error('position') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-1.5">
                                <label for="period_year" class="block text-sm font-medium text-ink">Periode</label>
                                <input id="period_year" name="period_year" type="text" required maxlength="20" value="{{ old('period_year', '2026/2027') }}"
                                       placeholder="Contoh: 2026/2027"
                                       class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm tabular-nums text-ink focus:border-accent focus:outline-none">
                                @error('period_year') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-1.5">
                                <label for="status" class="block text-sm font-medium text-ink">Status</label>
                                <select id="status" name="status" required class="block w-full rounded-md border border-line bg-canvas px-3 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                                    @foreach ($memberStatuses as $st)
                                        <option value="{{ $st->value }}" @selected(old('status', 'ACTIVE') === $st->value)>{{ $st->label() }}</option>
                                    @endforeach
                                </select>
                                @error('status') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit" class="w-full rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                                Simpan anggota
                            </button>
                        </form>
                    @endif
                </div>
            </section>

            {{-- Daftar anggota --}}
            <section class="lg:col-span-8">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="text-base font-semibold text-ink">Daftar pengurus ({{ $members->count() }})</h2>

                    <form action="{{ route('admin.orkemas.show', $orkemas) }}" method="GET" class="flex flex-wrap items-center gap-2">
                        <select name="period" aria-label="Filter periode" class="rounded-md border border-line bg-surface px-3 py-1.5 text-xs text-ink focus:border-accent focus:outline-none">
                            <option value="">Semua periode</option>
                            @foreach ($periods as $period)
                                <option value="{{ $period }}" @selected($periodFilter === $period)>{{ $period }}</option>
                            @endforeach
                        </select>
                        <select name="status" aria-label="Filter status anggota" class="rounded-md border border-line bg-surface px-3 py-1.5 text-xs text-ink focus:border-accent focus:outline-none">
                            <option value="">Semua status</option>
                            @foreach ($memberStatuses as $st)
                                <option value="{{ $st->value }}" @selected($statusFilter === $st)>{{ $st->label() }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="rounded-md bg-subtle px-3 py-1.5 text-xs font-medium text-ink hover:bg-line">Filter</button>
                    </form>
                </div>

                @if ($members->isEmpty())
                    <div class="mt-4 rounded-md border border-line bg-surface p-8 text-center">
                        <p class="text-sm text-muted">Belum ada anggota terdaftar untuk filter ini.</p>
                    </div>
                @else
                    <div class="mt-4 overflow-x-auto rounded-md border border-line bg-surface">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-line bg-subtle text-xs font-semibold text-muted">
                                <tr>
                                    <th class="px-4 py-3">Mahasiswa</th>
                                    <th class="px-4 py-3">Jabatan</th>
                                    <th class="px-4 py-3">Periode</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($members as $member)
                                    <tr>
                                        <td class="px-4 py-3.5">
                                            <p class="font-medium text-ink">{{ $member->user->full_name }}</p>
                                            <p class="text-xs tabular-nums text-muted">{{ $member->user->nim }}</p>
                                        </td>
                                        <td class="px-4 py-3.5 text-ink">{{ $member->position }}</td>
                                        <td class="px-4 py-3.5 tabular-nums text-muted">{{ $member->period_year }}</td>
                                        <td class="px-4 py-3.5">
                                            @include('partials.status-badge', ['status' => $member->status])
                                        </td>
                                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-3 text-xs font-medium">
                                                <a href="{{ route('admin.orkemas.members.edit', [$orkemas, $member]) }}" class="text-ink hover:text-accent">Ubah</a>
                                                <form
                                                    action="{{ route('admin.orkemas.members.destroy', [$orkemas, $member]) }}"
                                                    method="POST"
                                                    class="inline"
                                                    data-confirm-title="Hapus anggota?"
                                                    data-confirm-message="{{ $member->user->full_name }} akan dihapus dari daftar pengurus {{ $orkemas->abbreviation }} periode {{ $member->period_year }}."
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
                @endif
            </section>
        </div>
    </div>

    @include('partials.confirm-dialog')
@endsection