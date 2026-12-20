<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventStatus;
use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEventRequest;
use App\Http\Requests\Admin\UpdateEventRequest;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Orkemas;
use DomainException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedStatus = EventStatus::tryFrom(strtoupper((string) $request->query('status', '')));

        $events = Event::query()
            ->with('orkemas')
            ->withCount([
                'registrations',
                'confirmedRegistrations',
                'registrations as pending_registrations_count' => fn ($query) => $query
                    ->where('status', RegistrationStatus::PENDING->value),
            ])
            ->when($selectedStatus, fn ($query, EventStatus $status) => $query->where('status', $status->value))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->orderByRaw('CASE WHEN event_date > ? THEN 0 ELSE 1 END', [now()])
            ->orderBy('event_date')
            ->paginate(12)
            ->withQueryString();

        return view('admin.events.index', [
            'events' => $events,
            'statuses' => EventStatus::cases(),
            'selectedStatus' => $selectedStatus,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $orkemasList = Orkemas::query()->active()->orderBy('type')->orderBy('name')->get();

        return view('admin.events.form', [
            'event' => null,
            'orkemasList' => $orkemasList,
            'statuses' => EventStatus::cases(),
            'confirmedCount' => 0,
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $event = Event::create([
            'orkemas_id' => $validated['orkemas_id'] ?? null,
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'event_date' => $validated['event_date'],
            'location' => $validated['location'],
            'quota' => (int) $validated['quota'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.events.registrations', $event)
            ->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event): View
    {
        $orkemasList = Orkemas::query()
            ->orderByDesc('is_active')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $confirmedCount = $event->confirmedRegistrations()->count();

        return view('admin.events.form', [
            'event' => $event,
            'orkemasList' => $orkemasList,
            'statuses' => EventStatus::cases(),
            'confirmedCount' => $confirmedCount,
        ]);
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $validated = $request->validated();
        $newQuota = (int) $validated['quota'];

        try {
            $result = DB::transaction(function () use ($event, $validated, $newQuota): array {
                $lockedEvent = Event::query()
                    ->whereKey($event->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $confirmedCount = $lockedEvent->confirmedRegistrations()->count();

                if ($newQuota < $confirmedCount) {
                    return [
                        'ok' => false,
                        'confirmed' => $confirmedCount,
                    ];
                }

                $lockedEvent->update([
                    'orkemas_id' => $validated['orkemas_id'] ?? null,
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'event_date' => $validated['event_date'],
                    'location' => $validated['location'],
                    'quota' => $newQuota,
                    'status' => $validated['status'],
                ]);

                return ['ok' => true];
            });
        } catch (QueryException $e) {
            if ($e->getCode() === '45000') {
                return back()
                    ->withInput()
                    ->withErrors(['quota' => 'Kuota event tidak boleh lebih kecil dari jumlah pendaftar Dikonfirmasi.']);
            }

            throw $e;
        }

        if (! $result['ok']) {
            return back()
                ->withInput()
                ->withErrors([
                    'quota' => "Kuota tidak boleh kurang dari {$result['confirmed']} pendaftar yang sudah dikonfirmasi.",
                ]);
        }

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Data event berhasil diperbarui.');
    }

    public function close(Event $event): RedirectResponse
    {
        $event->close();

        return back()->with('success', 'Pendaftaran event berhasil ditutup.');
    }

    public function reopen(Event $event): RedirectResponse
    {
        $event->reopen();

        return back()->with('success', 'Event berhasil dibuka kembali.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event beserta seluruh data pendaftarannya berhasil dihapus.');
    }

    // ---------- UC18: Daftar & Verifikasi Pendaftar ----------

    public function registrations(Request $request, Event $event): View
    {
        $selectedStatus = RegistrationStatus::tryFrom(strtoupper((string) $request->query('status', '')));

        $event->load('orkemas');
        $event->loadCount('confirmedRegistrations');

        $statusCounts = $event->registrations()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $registrations = $event->registrations()
            ->with('user')
            ->when($selectedStatus, fn ($query, RegistrationStatus $status) => $query->where('status', $status->value))
            ->orderByRaw(
                "CASE status WHEN 'PENDING' THEN 0 WHEN 'CONFIRMED' THEN 1 WHEN 'CANCELLED' THEN 2 ELSE 3 END"
            )
            ->orderBy('registered_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.events.registrations', [
            'event' => $event,
            'registrations' => $registrations,
            'statuses' => RegistrationStatus::cases(),
            'selectedStatus' => $selectedStatus,
            'statusCounts' => $statusCounts,
        ]);
    }

    public function approveRegistration(Event $event, EventRegistration $registration): RedirectResponse
    {
        return $this->processVerification($event, $registration, RegistrationStatus::CONFIRMED);
    }

    public function rejectRegistration(Event $event, EventRegistration $registration): RedirectResponse
    {
        return $this->processVerification($event, $registration, RegistrationStatus::REJECTED);
    }

    private function processVerification(
        Event $event,
        EventRegistration $registration,
        RegistrationStatus $targetStatus
    ): RedirectResponse {
        try {
            $result = DB::transaction(function () use ($event, $registration, $targetStatus): array {
                $lockedEvent = Event::query()
                    ->whereKey($event->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedRegistration = EventRegistration::query()
                    ->with('user')
                    ->whereKey($registration->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless($lockedRegistration->event_id === $lockedEvent->id, 404);

                if ($lockedRegistration->status !== RegistrationStatus::PENDING) {
                    return [
                        'ok' => false,
                        'message' => 'Hanya pendaftaran berstatus Menunggu Verifikasi yang dapat diproses.',
                    ];
                }

                if ($targetStatus === RegistrationStatus::CONFIRMED && $lockedEvent->getAvailableSeats() <= 0) {
                    return [
                        'ok' => false,
                        'message' => 'Kuota event sudah penuh. Pendaftaran tetap berstatus Menunggu Verifikasi.',
                    ];
                }

                $lockedRegistration->setRelation('event', $lockedEvent);
                $lockedRegistration->updateStatus($targetStatus);

                $studentName = $lockedRegistration->user->full_name;

                return [
                    'ok' => true,
                    'message' => $targetStatus === RegistrationStatus::CONFIRMED
                        ? "Pendaftaran {$studentName} berhasil disetujui."
                        : "Pendaftaran {$studentName} telah ditolak.",
                ];
            });
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (QueryException $e) {
            if ($e->getCode() === '45000') {
                return back()->with('error', 'Verifikasi gagal karena melanggar aturan kuota atau status pendaftaran.');
            }

            throw $e;
        }

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}