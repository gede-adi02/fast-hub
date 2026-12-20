<?php

namespace App\Http\Controllers\User;

use App\Enums\EventStatus;
use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EventRegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $selectedStatus = RegistrationStatus::tryFrom(strtoupper((string) $request->query('status', '')));

        $registrations = $request->user()
            ->eventRegistrations()
            ->with([
                'event' => fn ($query) => $query
                    ->with('orkemas')
                    ->withCount('confirmedRegistrations'),
            ])
            ->when($selectedStatus, fn ($query, RegistrationStatus $status) => $query->where('status', $status->value))
            ->latest('registered_at')
            ->paginate(10)
            ->withQueryString();

        return view('user.registrations.index', [
            'registrations' => $registrations,
            'statuses' => RegistrationStatus::cases(),
            'selectedStatus' => $selectedStatus,
        ]);
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $user = $request->user();

        try {
            $result = DB::transaction(function () use ($user, $event): array {
                $lockedEvent = Event::query()
                    ->whereKey($event->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedEvent->status !== EventStatus::PUBLISHED || ! $lockedEvent->event_date->isFuture()) {
                    return [
                        'ok' => false,
                        'message' => 'Event sudah ditutup atau telah berlangsung.',
                    ];
                }

                $existing = EventRegistration::query()
                    ->where('event_id', $lockedEvent->id)
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    if (in_array($existing->status, [RegistrationStatus::PENDING, RegistrationStatus::CONFIRMED], true)) {
                        return [
                            'ok' => false,
                            'message' => 'Anda sudah terdaftar pada event ini.',
                        ];
                    }

                    if ($existing->status === RegistrationStatus::REJECTED) {
                        return [
                            'ok' => false,
                            'message' => 'Pendaftaran Anda sebelumnya pernah ditolak dan tidak dapat diajukan ulang.',
                        ];
                    }
                }

                if ($lockedEvent->getAvailableSeats() <= 0) {
                    return [
                        'ok' => false,
                        'message' => 'Kuota event sudah penuh.',
                    ];
                }

                if ($existing && $existing->status === RegistrationStatus::CANCELLED) {
                    $existing->reregister();

                    return [
                        'ok' => true,
                        'message' => 'Pendaftaran ulang berhasil diajukan dan sedang menunggu verifikasi Admin.',
                    ];
                }

                EventRegistration::create([
                    'event_id' => $lockedEvent->id,
                    'user_id' => $user->id,
                    'status' => RegistrationStatus::PENDING,
                ]);

                return [
                    'ok' => true,
                    'message' => 'Pendaftaran berhasil diajukan dan sedang menunggu verifikasi Admin.',
                ];
            });
        } catch (QueryException $e) {
            if (in_array($e->getCode(), ['23000', '45000'], true)) {
                return back()->with('error', 'Pendaftaran tidak dapat diproses saat ini. Muat ulang halaman dan coba kembali.');
            }

            throw $e;
        }

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function cancel(Request $request, EventRegistration $registration): RedirectResponse
    {
        abort_unless($registration->user_id === $request->user()->id, 403);

        $result = DB::transaction(function () use ($request, $registration): array {
            $locked = EventRegistration::query()
                ->with('event')
                ->whereKey($registration->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($locked->user_id === $request->user()->id, 403);

            if (! $locked->canBeCancelled()) {
                return [
                    'ok' => false,
                    'message' => 'Pendaftaran tidak dapat dibatalkan karena status sudah final atau event telah berlangsung.',
                ];
            }

            $locked->cancel();

            return [
                'ok' => true,
                'message' => 'Pendaftaran event berhasil dibatalkan.',
            ];
        });

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}