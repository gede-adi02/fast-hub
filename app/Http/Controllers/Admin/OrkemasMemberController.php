<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MemberStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreOrkemasMemberRequest;
use App\Http\Requests\Admin\UpdateOrkemasMemberRequest;
use App\Models\Orkemas;
use App\Models\OrkemasMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrkemasMemberController extends Controller
{
    public function store(StoreOrkemasMemberRequest $request, Orkemas $orkemas): RedirectResponse
    {
        $validated = $request->validated();

        $orkemas->members()->create([
            'user_id' => $validated['user_id'],
            'position' => $validated['position'],
            'period_year' => $validated['period_year'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.orkemas.show', $orkemas)
            ->with('success', 'Anggota Orkemas berhasil ditambahkan.');
    }

    public function edit(Orkemas $orkemas, OrkemasMember $member): View
    {
        $member->load('user');

        return view('admin.orkemas.member-edit', [
            'orkemas' => $orkemas,
            'member' => $member,
            'memberStatuses' => MemberStatus::cases(),
        ]);
    }

    public function update(
        UpdateOrkemasMemberRequest $request,
        Orkemas $orkemas,
        OrkemasMember $member
    ): RedirectResponse {
        $validated = $request->validated();

        $member->update([
            'position' => $validated['position'],
            'period_year' => $validated['period_year'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.orkemas.show', $orkemas)
            ->with('success', 'Data anggota Orkemas berhasil diperbarui.');
    }

    public function destroy(Orkemas $orkemas, OrkemasMember $member): RedirectResponse
    {
        $member->delete();

        return redirect()
            ->route('admin.orkemas.show', $orkemas)
            ->with('success', 'Anggota Orkemas berhasil dihapus.');
    }
}