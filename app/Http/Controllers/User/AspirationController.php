<?php

namespace App\Http\Controllers\User;

use App\Enums\AspirationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreAspirationRequest;
use App\Models\Aspiration;
use App\Models\Orkemas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AspirationController extends Controller
{
    public function index(Request $request): View
    {
        $selectedStatus = AspirationStatus::tryFrom(strtoupper((string) $request->query('status', '')));

        $orkemasList = Orkemas::query()
            ->active()
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $aspirations = $request->user()
            ->aspirations()
            ->with(['orkemas', 'responder'])
            ->when($selectedStatus, fn ($query, AspirationStatus $status) => $query->where('status', $status->value))
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('user.aspirations.index', [
            'aspirations' => $aspirations,
            'orkemasList' => $orkemasList,
            'statuses' => AspirationStatus::cases(),
            'selectedStatus' => $selectedStatus,
        ]);
    }

    public function store(StoreAspirationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Aspiration::create([
            'user_id' => $request->user()->id,
            'orkemas_id' => $validated['orkemas_id'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => AspirationStatus::PENDING,
            'responded_by' => null,
            'admin_response' => null,
            'responded_at' => null,
        ]);

        return redirect()
            ->route('user.aspirations.index')
            ->with('success', 'Aspirasi berhasil dikirim dan sedang menunggu tinjauan Admin.');
    }
}