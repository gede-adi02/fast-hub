@extends('layouts.app')

@section('title', $event->title)

@section('content')
    @php
        $isUpcoming = $event->event_date->isFuture();
        $available = $event->available_seats;
        $confirmed = (int) ($event->confirmed_registrations_count ?? 0);
        $fillPercent = $event->quota > 0 ? min(100, (int) round(($confirmed / $event->quota) * 100)) : 0;
        use App\Enums\RegistrationStatus;
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('events.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke katalog event
        </a>

        <div class="mt-6 grid gap-10 lg:grid-cols-12">
            <article class="lg:col-span-8">
                <div class="border-b border-line pb-6">
                    <p class="text-sm font-medium text-muted">
                        Penyelenggara:
                        @if ($event->orkemas)
                            <a href="{{ route('orkemas.show', $event->orkemas) }}" class="text-accent hover:underline">
                                {{ $event->orkemas->abbreviation }}
                            </a>
                        @else
                            <span class="text-ink">Fakultas Sains dan Teknologi</span>
                        @endif
                    </p>
                    <h1 class="mt-2 text-2xl font-bold leading-tight tracking-tight text-ink sm:text-3xl">
                        {{ $event->title }}
                    </h1>
                </div>

                @if ($event->description)
                    <div class="mt-6 max-w-3xl whitespace-pre-line text-base leading-relaxed text-ink">
                        {{ $event->description }}
                    </div>
                @else
                    <p class="mt-6 text-sm text-muted">Belum ada deskripsi rinci untuk event ini.</p>
                @endif
            </article>

            {{-- Panel detail jadwal & status pendaftaran --}}
            <aside class="lg:col-span-4">
                <div class="rounded-lg border border-line bg-surface p-6 space-y-5">
                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="text-xs font-medium text-muted">Waktu pelaksanaan</dt>
                            <dd class="mt-0.5 font-medium tabular-nums text-ink">
                                {{ $event->event_date->translatedFormat('l, d F Y') }}
                                <span class="block text-muted font-normal">{{ $event->event_date->format('H:i') }} WITA</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-muted">Lokasi</dt>
                            <dd class="mt-0.5 font-medium text-ink">{{ $event->location }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-muted">Ketersediaan kursi</dt>
                            <dd class="mt-2 space-y-1.5">
                                <div class="h-2 w-full overflow-hidden rounded-full bg-subtle">
                                    <div class="h-full rounded-full {{ $available > 0 ? 'bg-accent' : 'bg-rose-600 dark:bg-rose-400' }}" style="width: {{ $fillPercent }}%"></div>
                                </div>
                                <p class="text-xs tabular-nums text-muted">
                                    <span class="font-semibold text-ink">{{ $available }} kursi tersisa</span> dari total {{ $event->quota }} kuota ({{ $confirmed }} terkonfirmasi).
                                </p>
                            </dd>
                        </div>
                    </dl>

                    <div class="border-t border-line pt-5">
                        @guest
                            @if ($event->isOpenForRegistration())
                                <a href="{{ route('login') }}"
                                class="block w-full rounded-md bg-accent px-4 py-2.5 text-center text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                                    Masuk untuk mendaftar
                                </a>
                            @else
                                <p class="text-center text-sm text-muted">
                                    {{ ! $isUpcoming ? 'Event ini sudah berlangsung.' : 'Kuota pendaftaran sudah penuh.' }}
                                </p>
                            @endif
                        @else
                            @if (auth()->user()->isAdmin())
                                <p class="rounded-md bg-subtle px-3.5 py-2.5 text-xs leading-relaxed text-muted">
                                    Akun Admin mengelola event dan verifikasi pendaftar melalui panel Admin, tidak melakukan pendaftaran peserta.
                                </p>
                            @elseif ($userRegistration)
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-line bg-canvas p-3.5 text-sm">
                                        <span class="text-xs text-muted">Status Anda</span>
                                        @include('partials.status-badge', ['status' => $userRegistration->status])
                                    </div>

                                    @if ($userRegistration->status === RegistrationStatus::REJECTED)
                                        <p class="text-xs leading-relaxed text-muted">
                                            Pendaftaran Anda sebelumnya telah ditolak oleh Admin dan tidak dapat diajukan ulang.
                                        </p>
                                    @elseif ($userRegistration->status === RegistrationStatus::CANCELLED)
                                        @if ($event->isOpenForRegistration())
                                            <form action="{{ route('user.events.register', $event) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="w-full rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                                                    Daftar ulang event
                                                </button>
                                            </form>
                                            <p class="text-xs leading-relaxed text-muted">
                                                Pengajuan ulang akan mengubah status pendaftaran sebelumnya kembali menjadi Menunggu Verifikasi.
                                            </p>
                                        @else
                                            <p class="text-xs leading-relaxed text-muted">
                                                {{ ! $isUpcoming ? 'Event ini sudah berlangsung.' : 'Kuota pendaftaran sudah penuh sehingga belum dapat mendaftar ulang.' }}
                                            </p>
                                        @endif
                                    @elseif ($userRegistration->canBeCancelled())
                                        <form
                                            action="{{ route('user.events.cancel', $userRegistration) }}"
                                            method="POST"
                                            data-confirm-title="Batalkan pendaftaran event?"
                                            data-confirm-message="Pendaftaran Anda pada {{ $event->title }} akan diubah menjadi Dibatalkan."
                                            data-confirm-label="Ya, batalkan"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="w-full rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-medium text-rose-700 transition-colors hover:border-rose-300 hover:bg-rose-50 dark:text-rose-400 dark:hover:border-rose-800 dark:hover:bg-rose-950/50">
                                                Batalkan pendaftaran
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('user.events.index') }}" class="block text-center text-xs font-medium text-accent hover:underline">
                                        Lihat riwayat pendaftaran saya
                                    </a>
                                </div>
                            @elseif ($event->isOpenForRegistration())
                                <form action="{{ route('user.events.register', $event) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                                        Daftar event
                                    </button>
                                </form>
                                <p class="mt-2.5 text-xs leading-relaxed text-muted">
                                    Pendaftaran berstatus Menunggu Verifikasi sampai disetujui Admin.
                                </p>
                            @else
                                <p class="text-center text-sm text-muted">
                                    {{ ! $isUpcoming ? 'Event ini sudah berlangsung.' : 'Kuota pendaftaran sudah penuh.' }}
                                </p>
                            @endif
                        @endguest
                    </div>
                </div>
            </aside>
        </div>
    </div>
@include('partials.confirm-dialog')
@endsection