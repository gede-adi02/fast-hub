<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MemberStatus;
use App\Enums\OrkemasType;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreOrkemasRequest;
use App\Http\Requests\Admin\UpdateOrkemasRequest;
use App\Models\Orkemas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class OrkemasController extends Controller
{
    public function index(Request $request): View
    {
        $selectedType = OrkemasType::tryFrom(strtoupper((string) $request->query('type', '')));
        $statusFilter = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $orkemasList = Orkemas::query()
            ->withCount(['members', 'announcements', 'events', 'aspirations'])
            ->when($selectedType, fn ($query, OrkemasType $type) => $query->ofType($type))
            ->when($statusFilter === 'aktif', fn ($query) => $query->where('is_active', true))
            ->when($statusFilter === 'nonaktif', fn ($query) => $query->where('is_active', false))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('abbreviation', 'like', "%{$search}%");
                });
            })
            ->orderBy('type')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.orkemas.index', [
            'orkemasList' => $orkemasList,
            'types' => OrkemasType::cases(),
            'selectedType' => $selectedType,
            'statusFilter' => $statusFilter,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.orkemas.form', [
            'orkemas' => null,
            'types' => OrkemasType::cases(),
        ]);
    }

    public function store(StoreOrkemasRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $logoPath = null;

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('orkemas/logos', 'public');
        }

        try {
            $orkemas = Orkemas::create([
                'name' => $validated['name'],
                'abbreviation' => $validated['abbreviation'],
                'type' => $validated['type'],
                'description' => $validated['description'] ?? null,
                'contact_email' => $validated['contact_email'] ?? null,
                'logo_url' => $logoPath,
                'is_active' => (bool) $validated['is_active'],
            ]);
        } catch (Throwable $e) {
            if ($logoPath) {
                Storage::disk('public')->delete($logoPath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.orkemas.show', $orkemas)
            ->with('success', 'Orkemas berhasil ditambahkan.');
    }

    public function show(Request $request, Orkemas $orkemas): View
    {
        $periodFilter = trim((string) $request->query('period', ''));
        $statusFilter = MemberStatus::tryFrom(strtoupper((string) $request->query('status', '')));

        $periods = $orkemas->members()
            ->select('period_year')
            ->distinct()
            ->orderByDesc('period_year')
            ->pluck('period_year');

        $members = $orkemas->members()
            ->with('user')
            ->when($periodFilter !== '', fn ($query) => $query->forPeriod($periodFilter))
            ->when($statusFilter, fn ($query, MemberStatus $status) => $query->where('status', $status->value))
            ->orderByDesc('period_year')
            ->orderBy('status')
            ->orderBy('position')
            ->get();

        $activeUsers = User::query()
            ->where('role', Role::USER->value)
            ->active()
            ->orderBy('full_name')
            ->get();

        return view('admin.orkemas.show', [
            'orkemas' => $orkemas,
            'members' => $members,
            'periods' => $periods,
            'periodFilter' => $periodFilter,
            'statusFilter' => $statusFilter,
            'memberStatuses' => MemberStatus::cases(),
            'activeUsers' => $activeUsers,
        ]);
    }

    public function edit(Orkemas $orkemas): View
    {
        return view('admin.orkemas.form', [
            'orkemas' => $orkemas,
            'types' => OrkemasType::cases(),
        ]);
    }

    public function update(UpdateOrkemasRequest $request, Orkemas $orkemas): RedirectResponse
    {
        $validated = $request->validated();
        $oldLogoPath = $orkemas->logo_url;
        $newLogoPath = null;
        $shouldDeleteOld = false;

        $data = [
            'name' => $validated['name'],
            'abbreviation' => $validated['abbreviation'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
            'is_active' => (bool) $validated['is_active'],
        ];

        if ($request->hasFile('logo')) {
            $newLogoPath = $request->file('logo')->store('orkemas/logos', 'public');
            $data['logo_url'] = $newLogoPath;
            $shouldDeleteOld = true;
        } elseif ($request->boolean('remove_logo')) {
            $data['logo_url'] = null;
            $shouldDeleteOld = true;
        }

        try {
            $orkemas->update($data);
        } catch (Throwable $e) {
            if ($newLogoPath) {
                Storage::disk('public')->delete($newLogoPath);
            }

            throw $e;
        }

        if ($shouldDeleteOld && $this->isLocalStoragePath($oldLogoPath)) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        return redirect()
            ->route('admin.orkemas.show', $orkemas)
            ->with('success', 'Data Orkemas berhasil diperbarui.');
    }

    public function destroy(Orkemas $orkemas): RedirectResponse
    {
        $logoPath = $orkemas->logo_url;
        $orkemas->delete();

        if ($this->isLocalStoragePath($logoPath)) {
            Storage::disk('public')->delete($logoPath);
        }

        return redirect()
            ->route('admin.orkemas.index')
            ->with('success', 'Orkemas beserta data anggotanya berhasil dihapus.');
    }

    private function isLocalStoragePath(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        return ! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://');
    }
}