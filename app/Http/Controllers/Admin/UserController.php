<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', '');

        $users = User::query()
            ->users()
            ->withCount(['orkemasMemberships', 'eventRegistrations', 'aspirations'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('study_program', 'like', "%{$search}%");
                });
            })
            ->when($statusFilter === 'aktif', fn ($query) => $query->where('is_active', true))
            ->when($statusFilter === 'nonaktif', fn ($query) => $query->where('is_active', false))
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'statusFilter'));
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => null]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::create([
            'nim' => $validated['nim'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'study_program' => $validated['study_program'],
            'password_hash' => $validated['password'],
            'role' => Role::USER,
            'is_active' => (bool) $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun mahasiswa berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        abort_unless($user->isUser(), 404);

        return view('admin.users.form', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->isUser(), 404);

        $validated = $request->validated();

        $data = [
            'nim' => $validated['nim'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'study_program' => $validated['study_program'],
            'is_active' => (bool) $validated['is_active'],
        ];

        if (filled($validated['password'] ?? null)) {
            $data['password_hash'] = $validated['password'];
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data akun mahasiswa berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_unless($user->isUser(), 404);

        if ($user->hasHistory()) {
            return back()->with(
                'error',
                'Akun ini sudah memiliki riwayat keanggotaan, pendaftaran event, atau aspirasi sehingga tidak dapat dihapus. Nonaktifkan akun sebagai gantinya.'
            );
        }

        try {
            $user->delete();
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return back()->with('error', 'Akun masih terhubung dengan data lain. Nonaktifkan akun sebagai gantinya.');
            }

            throw $e;
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun mahasiswa berhasil dihapus.');
    }
}