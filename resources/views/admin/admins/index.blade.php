@extends('layouts.app')

@section('title', 'Kelola Akun Admin')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1.5">
                <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Kelola Akun Admin</h1>
                <p class="text-sm text-muted">Akun pengelola (role ADMIN). Anda tidak dapat menonaktifkan atau menghapus akun sendiri.</p>
            </div>
            <a href="{{ route('admin.admins.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-md bg-accent px-4 py-2 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                Tambah Admin
            </a>
        </div>

        @include('admin.partials.nav')

        <form action="{{ route('admin.admins.index') }}" method="GET" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, email, atau NIM" aria-label="Cari akun Admin"
                   class="w-full rounded-md border border-line bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none sm:w-64">
            <select name="status" aria-label="Filter status Admin" class="rounded-md border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-accent focus:outline-none">
                <option value="">Semua status</option>
                <option value="aktif" @selected($statusFilter === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($statusFilter === 'nonaktif')>Nonaktif</option>
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-md bg-subtle px-4 py-2 text-sm font-medium text-ink hover:bg-line">Terapkan</button>
                @if ($search !== '' || $statusFilter !== '')
                    <a href="{{ route('admin.admins.index') }}" class="text-sm font-medium text-muted hover:text-ink">Reset</a>
                @endif
            </div>
        </form>

        <div class="mt-6 overflow-x-auto rounded-md border border-line bg-surface">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-subtle text-xs font-semibold text-muted">
                    <tr>
                        <th class="px-4 py-3">Admin</th>
                        <th class="hidden px-4 py-3 sm:table-cell">Riwayat kelola</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($admins as $account)
                        @php
                            $isSelf = $account->id === auth()->id();
                            $historyCount = $account->announcements_created_count + $account->events_created_count + $account->aspirations_responded_count;
                        @endphp
                        <tr>
                            <td class="px-4 py-3.5">
                                <p class="font-medium text-ink">
                                    {{ $account->full_name }}
                                    @if ($isSelf)
                                        <span class="ml-1.5 rounded bg-accent-soft px-1.5 py-0.5 text-[11px] font-medium text-accent">Anda</span>
                                    @endif
                                </p>
                                <p class="text-xs text-muted">{{ $account->email }}</p>
                            </td>
                            <td class="hidden px-4 py-3.5 text-xs tabular-nums text-muted sm:table-cell">
                                {{ $historyCount > 0 ? $historyCount . ' catatan' : 'Belum ada' }}
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($account->is_active)
                                    <span class="rounded border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/60 dark:text-emerald-300">Aktif</span>
                                @else
                                    <span class="rounded border border-line bg-subtle px-2 py-0.5 text-xs font-medium text-muted">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-3 text-xs font-medium">
                                    <a href="{{ route('admin.admins.edit', $account) }}" class="text-ink hover:text-accent">Ubah</a>
                                    @if ($isSelf)
                                        <span class="text-muted">Akun aktif</span>
                                    @elseif ($historyCount > 0)
                                        <span class="text-muted" title="Akun memiliki riwayat; nonaktifkan bila tidak dipakai">Terkunci</span>
                                    @else
                                        <form
                                            action="{{ route('admin.admins.destroy', $account) }}"
                                            method="POST"
                                            class="inline"
                                            data-confirm-title="Hapus akun Admin?"
                                            data-confirm-message="Akun Admin {{ $account->full_name }} akan dihapus permanen."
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
            {{ $admins->links() }}
        </div>
    </div>

    @include('partials.confirm-dialog')
@endsection