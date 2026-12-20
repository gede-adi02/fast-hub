@extends('layouts.app')

@section('title', 'Kelola Aspirasi')

@section('content')
    @php
        $totalAspirations = (int) $statusCounts->sum();
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="space-y-1.5">
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Kelola Aspirasi</h1>
            <p class="text-sm text-muted">Tinjau masukan mahasiswa dan berikan tanggapan resmi. Tanggapan wajib diisi saat status diubah menjadi Selesai.</p>
        </header>

        @include('admin.partials.nav')

        {{-- Filter status cepat --}}
        <nav aria-label="Filter status aspirasi" class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('admin.aspirations.index', array_filter(['target' => $targetFilter, 'q' => $search])) }}"
               class="rounded-md px-3.5 py-1.5 text-sm font-medium tabular-nums transition-colors {{ ! $selectedStatus ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                Semua ({{ $totalAspirations }})
            </a>
            @foreach ($statuses as $status)
                <a href="{{ route('admin.aspirations.index', array_filter(['status' => $status->value, 'target' => $targetFilter, 'q' => $search])) }}"
                   class="rounded-md px-3.5 py-1.5 text-sm font-medium tabular-nums transition-colors {{ $selectedStatus === $status ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                    {{ $status->label() }} ({{ (int) $statusCounts->get($status->value, 0) }})
                </a>
            @endforeach
        </nav>

        <form action="{{ route('admin.aspirations.index') }}" method="GET" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
            @if ($selectedStatus)
                <input type="hidden" name="status" value="{{ $selectedStatus->value }}">
            @endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari subjek, pesan, nama, atau NIM" aria-label="Cari aspirasi"
                   class="w-full rounded-md border border-line bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none sm:w-72">
            <select name="target" aria-label="Filter tujuan aspirasi" class="rounded-md border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-accent focus:outline-none">
                <option value="">Semua tujuan</option>
                <option value="fakultas" @selected($targetFilter === 'fakultas')>Fakultas (umum)</option>
                @foreach ($orkemasList as $org)
                    <option value="{{ $org->id }}" @selected($targetFilter === (string) $org->id)>{{ $org->abbreviation }}</option>
                @endforeach
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-md bg-subtle px-4 py-2 text-sm font-medium text-ink hover:bg-line">Terapkan</button>
                @if ($search !== '' || $targetFilter !== '' || $selectedStatus)
                    <a href="{{ route('admin.aspirations.index') }}" class="text-sm font-medium text-muted hover:text-ink">Reset</a>
                @endif
            </div>
        </form>

        @if ($aspirations->isEmpty())
            <div class="mt-8 rounded-md border border-line bg-surface p-8 text-center">
                <p class="text-sm font-medium text-ink">Tidak ada aspirasi yang cocok.</p>
                <p class="mt-1 text-sm text-muted">Ubah filter status, tujuan, atau kata kunci pencarian.</p>
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-md border border-line bg-surface">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-subtle text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-4 py-3">Subjek & pengirim</th>
                            <th class="hidden px-4 py-3 md:table-cell">Tujuan</th>
                            <th class="hidden px-4 py-3 sm:table-cell">Dikirim</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($aspirations as $aspiration)
                            <tr>
                                <td class="px-4 py-3.5 align-top">
                                    <a href="{{ route('admin.aspirations.show', $aspiration) }}" class="font-semibold text-ink hover:text-accent">
                                        {{ $aspiration->subject }}
                                    </a>
                                    <p class="mt-0.5 text-xs text-muted">
                                        {{ $aspiration->user->full_name }} (<span class="tabular-nums">{{ $aspiration->user->nim }}</span>)
                                    </p>
                                </td>
                                <td class="hidden px-4 py-3.5 align-top text-muted md:table-cell">
                                    {{ $aspiration->orkemas?->abbreviation ?? 'Fakultas' }}
                                </td>
                                <td class="hidden px-4 py-3.5 align-top text-xs tabular-nums text-muted sm:table-cell">
                                    {{ $aspiration->created_at?->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="px-4 py-3.5 align-top">
                                    @include('partials.status-badge', ['status' => $aspiration->status])
                                </td>
                                <td class="px-4 py-3.5 text-right align-top whitespace-nowrap">
                                    <a href="{{ route('admin.aspirations.show', $aspiration) }}" class="text-xs font-medium text-accent hover:underline">
                                        Tinjau
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $aspirations->links() }}
            </div>
        @endif
    </div>
@endsection