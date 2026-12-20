<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdminRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAccountController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', '');

        $admins = User::query()
            ->admins()
            ->withCount(['announcementsCreated', 'eventsCreated', 'aspirationsResponded'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                });
            })
            ->when($statusFilter === 'aktif', fn ($query) => $query->where('is_active', true))
            ->when($statusFilter === 'nonaktif', fn ($query) => $query->where('is_active', false))
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.admins.index', compact('admins', 'search', 'statusFilter'));
    }

    public function create(): View
    {
        return view('admin.admins.form', ['admin' => null]);
    }

    public function store(StoreAdminRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::create([
            'nim' => $validated['nim'] ?? null,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'study_program' => $validated['study_program'] ?? null,
            'password_hash' => $validated['password'],
            'role' => Role::ADMIN,
            'is_active' => (bool) $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Akun Admin berhasil ditambahkan.');
    }

    public function edit(User $admin): View
    {
        abort_unless($admin->isAdmin(), 404);

        return view('admin.admins.form', compact('admin'));
    }

    public function update(UpdateAdminRequest $request, User $admin): RedirectResponse
    {
        abort_unless($admin->isAdmin(), 404);

        $validated = $request->validated();
        $isActive = (bool) $validated['is_active'];

        if ($admin->id === $request->user()->id && ! $isActive) {
            return back()
                ->withInput()
                ->with('error', 'Akun Admin yang sedang digunakan tidak dapat dinonaktifkan.');
        }

        $data = [
            'nim' => $validated['nim'] ?? null,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'study_program' => $validated['study_program'] ?? null,
            'is_active' => $isActive,
        ];

        if (filled($validated['password'] ?? null)) {
            $data['password_hash'] = $validated['password'];
        }

        $admin->update($data);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Data akun Admin berhasil diperbarui.');
    }

    public function destroy(Request $request, User $admin): RedirectResponse
    {
        abort_unless($admin->isAdmin(), 404);

        if ($admin->id === $request->user()->id) {
            return back()->with('error', 'Akun Admin yang sedang digunakan tidak dapat dihapus.');
        }

        if ($admin->hasHistory()) {
            return back()->with(
                'error',
                'Akun Admin ini sudah memiliki riwayat pengumuman, event, atau tanggapan aspirasi sehingga tidak dapat dihapus. Nonaktifkan akun sebagai gantinya.'
            );
        }

        try {
            $admin->delete();
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return back()->with('error', 'Akun Admin masih terhubung dengan data lain. Nonaktifkan akun sebagai gantinya.');
            }

            throw $e;
        }

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Akun Admin berhasil dihapus.');
    }
}