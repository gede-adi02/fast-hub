@extends('layouts.app')

@section('title', 'Aspirasi')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="space-y-1.5">
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Aspirasi</h1>
            <p class="text-sm text-muted">Sampaikan masukan untuk Orkemas tertentu atau fakultas secara umum, lalu pantau tindak lanjutnya.</p>
        </header>

        @include('user.partials.nav')

        <div class="mt-8 grid gap-10 lg:grid-cols-12">
            {{-- Form kirim aspirasi --}}
            <section class="lg:col-span-5">
                <div class="rounded-lg border border-line bg-surface p-6 lg:sticky lg:top-24">
                    <h2 class="text-base font-semibold text-ink">Kirim aspirasi baru</h2>

                    <form action="{{ route('user.aspirations.store') }}" method="POST" class="mt-5 space-y-4">
                        @csrf

                        <div class="space-y-1.5">
                            <label for="orkemas_id" class="block text-sm font-medium text-ink">Tujuan</label>
                            <select
                                id="orkemas_id"
                                name="orkemas_id"
                                class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none"
                            >
                                <option value="">Fakultas (umum)</option>
                                @foreach ($orkemasList as $org)
                                    <option value="{{ $org->id }}" @selected((string) old('orkemas_id') === (string) $org->id)>
                                        {{ $org->abbreviation }} ({{ $org->name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('orkemas_id')
                                <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="subject" class="block text-sm font-medium text-ink">Subjek</label>
                            <input
                                id="subject"
                                name="subject"
                                type="text"
                                value="{{ old('subject') }}"
                                required
                                maxlength="150"
                                placeholder="Ringkasan singkat masukan Anda"
                                class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none"
                            >
                            @error('subject')
                                <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="message" class="block text-sm font-medium text-ink">Pesan</label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                required
                                maxlength="5000"
                                placeholder="Tuliskan detail masukan, konteks, atau usulan perbaikan."
                                class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm leading-relaxed text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover"
                        >
                            Kirim aspirasi
                        </button>
                    </form>
                </div>
            </section>

            {{-- Riwayat aspirasi --}}
            <section class="lg:col-span-7">
                <div class="flex flex-col gap-3 border-b border-line pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="text-base font-semibold text-ink">Riwayat aspirasi saya</h2>

                    <div class="flex flex-wrap gap-1.5">
                        <a href="{{ route('user.aspirations.index') }}"
                           class="rounded-md px-2.5 py-1 text-xs font-medium transition-colors {{ ! $selectedStatus ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                            Semua
                        </a>
                        @foreach ($statuses as $status)
                            <a href="{{ route('user.aspirations.index', ['status' => $status->value]) }}"
                               class="rounded-md px-2.5 py-1 text-xs font-medium transition-colors {{ $selectedStatus === $status ? 'bg-accent text-accent-ink' : 'border border-line bg-surface text-muted hover:text-ink' }}">
                                {{ $status->label() }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @if ($aspirations->isEmpty())
                    <div class="mt-6 rounded-md border border-line bg-surface p-8 text-center">
                        <p class="text-sm font-medium text-ink">Belum ada aspirasi.</p>
                        <p class="mt-1 text-sm text-muted">
                            {{ $selectedStatus ? 'Tidak ada aspirasi dengan status yang dipilih.' : 'Gunakan formulir di samping untuk menyampaikan masukan pertama Anda.' }}
                        </p>
                    </div>
                @else
                    <ul class="mt-4 space-y-4">
                        @foreach ($aspirations as $aspiration)
                            <li class="rounded-md border border-line bg-surface p-5 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                        <span class="rounded bg-subtle px-2 py-0.5 font-medium text-ink">
                                            {{ $aspiration->orkemas?->abbreviation ?? 'Fakultas' }}
                                        </span>
                                        <time datetime="{{ $aspiration->created_at?->toIso8601String() }}" class="tabular-nums">
                                            {{ $aspiration->created_at?->translatedFormat('d M Y, H:i') }}
                                        </time>
                                    </div>
                                    @include('partials.status-badge', ['status' => $aspiration->status])
                                </div>

                                <h3 class="text-base font-semibold leading-snug text-ink">
                                    {{ $aspiration->subject }}
                                </h3>

                                <p class="whitespace-pre-line text-sm leading-relaxed text-muted">
                                    {{ $aspiration->message }}
                                </p>

                                @if (filled($aspiration->admin_response))
                                    <div class="mt-2 rounded-r-md border-l-2 border-accent bg-subtle p-4 space-y-1.5">
                                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
                                            <span class="font-semibold text-ink">
                                                Tanggapan {{ $aspiration->responder?->full_name ?? 'Admin' }}
                                            </span>
                                            @if ($aspiration->responded_at)
                                                <time datetime="{{ $aspiration->responded_at->toIso8601String() }}" class="tabular-nums">
                                                    {{ $aspiration->responded_at->translatedFormat('d M Y, H:i') }}
                                                </time>
                                            @endif
                                        </div>
                                        <p class="whitespace-pre-line text-sm leading-relaxed text-ink">
                                            {{ $aspiration->admin_response }}
                                        </p>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-6">
                        {{ $aspirations->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection