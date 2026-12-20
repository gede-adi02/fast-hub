<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AspirationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RespondAspirationRequest;
use App\Models\Aspiration;
use App\Models\Orkemas;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class AspirationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedStatus = AspirationStatus::tryFrom(strtoupper((string) $request->query('status', '')));
        $targetFilter = trim((string) $request->query('target', ''));

        $statusCounts = Aspiration::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $aspirations = Aspiration::query()
            ->with(['user', 'orkemas', 'responder'])
            ->when($selectedStatus, fn ($query, AspirationStatus $status) => $query->where('status', $status->value))
            ->when($targetFilter === 'fakultas', fn ($query) => $query->whereNull('orkemas_id'))
            ->when($targetFilter !== '' && $targetFilter !== 'fakultas' && ctype_digit($targetFilter), function ($query) use ($targetFilter): void {
                $query->where('orkemas_id', (int) $targetFilter);
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('subject', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search): void {
                            $userQuery->where('full_name', 'like', "%{$search}%")
                                ->orWhere('nim', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByRaw("CASE status WHEN 'PENDING' THEN 0 WHEN 'IN_REVIEW' THEN 1 ELSE 2 END")
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString();

        $orkemasList = Orkemas::query()->orderBy('type')->orderBy('name')->get();

        return view('admin.aspirations.index', [
            'aspirations' => $aspirations,
            'statuses' => AspirationStatus::cases(),
            'statusCounts' => $statusCounts,
            'orkemasList' => $orkemasList,
            'selectedStatus' => $selectedStatus,
            'targetFilter' => $targetFilter,
            'search' => $search,
        ]);
    }

    public function show(Aspiration $aspiration): View
    {
        $aspiration->load(['user', 'orkemas', 'responder']);

        return view('admin.aspirations.show', [
            'aspiration' => $aspiration,
        ]);
    }

    public function respond(RespondAspirationRequest $request, Aspiration $aspiration): RedirectResponse
    {
        $validated = $request->validated();
        $newStatus = AspirationStatus::from($validated['status']);

        try {
            $aspiration->respond(
                $request->user(),
                $newStatus,
                $validated['admin_response'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (QueryException $e) {
            if ($e->getCode() === '45000') {
                return back()->withInput()->with('error', 'Tanggapan gagal disimpan karena melanggar aturan status aspirasi.');
            }

            throw $e;
        }

        return redirect()
            ->route('admin.aspirations.show', $aspiration)
            ->with('success', 'Tanggapan aspirasi berhasil disimpan.');
    }
}