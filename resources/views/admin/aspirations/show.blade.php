@extends('layouts.app')

@section('title', 'Tinjau Aspirasi')

@section('content')
    @php
        use App\Enums\AspirationStatus;
        $defaultStatus = old('status', $aspiration->status === AspirationStatus::RESOLVED ? 'RESOLVED' : 'IN_REVIEW');
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('admin.aspirations.index') }}" class="text-sm font-medium text-muted hover:text-ink">
            Kembali ke kelola aspirasi
        </a>

        <div class="mt-6 grid gap-8 lg:grid-cols-12">
            {{-- Detail aspirasi mahasiswa --}}
            <article class="space-y-6 lg:col-span-7">
                <div class="rounded-lg border border-line bg-surface p-6 sm:p-8 space-y-5">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line pb-5">
                        <div class="space-y-1.5">
                            <span class="inline-block rounded bg-subtle px-2.5 py-0.5 text-xs font-medium text-ink">
                                Tujuan: {{ $aspiration->orkemas?->abbreviation ?? 'Fakultas (umum)' }}
                            </span>
                            <h1 class="text-xl font-bold leading-snug tracking-tight text-ink sm:text-2xl">
                                {{ $aspiration->subject }}
                            </h1>
                        </div>
                        @include('partials.status-badge', ['status' => $aspiration->status])
                    </div>

                    <div class="whitespace-pre-line text-sm leading-relaxed text-ink">
                        {{ $aspiration->message }}
                    </div>

                    <dl class="grid gap-4 border-t border-line pt-5 text-xs sm:grid-cols-2">
                        <div>
                            <dt class="text-muted">Pengirim</dt>
                            <dd class="mt-0.5 font-medium text-ink">{{ $aspiration->user->full_name }}</dd>
                            <dd class="tabular-nums text-muted">{{ $aspiration->user->nim }} — {{ $aspiration->user->study_program }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Waktu dikirim</dt>
                            <dd class="mt-0.5 font-medium tabular-nums text-ink">
                                {{ $aspiration->created_at?->translatedFormat('d F Y, H:i') }}
                            </dd>
                        </div>
                    </dl>
                </div>

                @if (filled($aspiration->admin_response))
                    <div class="rounded-r-md border-l-2 border-accent bg-subtle p-5 space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
                            <span class="font-semibold text-ink">
                                Tanggapan terakhir oleh {{ $aspiration->responder?->full_name ?? 'Admin' }}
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
            </article>

            {{-- Form tanggapan Admin --}}
            <section class="lg:col-span-5">
                <div class="rounded-lg border border-line bg-surface p-6 lg:sticky lg:top-24">
                    <h2 class="text-base font-semibold text-ink">Perbarui status & tanggapan</h2>

                    <form action="{{ route('admin.aspirations.respond', $aspiration) }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-1.5">
                            <label for="status" class="block text-sm font-medium text-ink">Status baru</label>
                            <select id="status" name="status" required class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink focus:border-accent focus:outline-none">
                                <option value="IN_REVIEW" @selected($defaultStatus === 'IN_REVIEW')>Sedang Ditinjau</option>
                                <option value="RESOLVED" @selected($defaultStatus === 'RESOLVED')>Selesai</option>
                            </select>
                            @error('status') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="admin_response" class="block text-sm font-medium text-ink">
                                Tanggapan Admin
                                <span id="response-requirement-note" class="text-xs font-normal text-muted">(opsional)</span>
                            </label>
                            <textarea
                                id="admin_response"
                                name="admin_response"
                                rows="6"
                                maxlength="5000"
                                placeholder="Tuliskan catatan tindak lanjut atau jawaban resmi untuk mahasiswa."
                                class="block w-full rounded-md border border-line bg-canvas px-3.5 py-2.5 text-sm leading-relaxed text-ink placeholder:text-muted/70 focus:border-accent focus:outline-none"
                            >{{ old('admin_response', $aspiration->admin_response) }}</textarea>
                            @error('admin_response') <p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="w-full rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                            Simpan tanggapan
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>

    <script>
        (() => {
            const statusSelect = document.getElementById('status');
            const responseInput = document.getElementById('admin_response');
            const note = document.getElementById('response-requirement-note');
            if (!statusSelect || !responseInput || !note) return;

            const syncRequirement = () => {
                const isResolved = statusSelect.value === 'RESOLVED';
                responseInput.required = isResolved;
                note.textContent = isResolved ? '(wajib)' : '(opsional)';
            };

            syncRequirement();
            statusSelect.addEventListener('change', syncRequirement);
        })();
    </script>
@endsection