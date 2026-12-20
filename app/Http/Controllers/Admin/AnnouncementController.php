<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AnnouncementStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Orkemas;
use DomainException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategoryId = $request->integer('category_id') ?: null;
        $selectedStatus = AnnouncementStatus::tryFrom(strtoupper((string) $request->query('status', '')));

        $announcements = Announcement::query()
            ->with(['category', 'orkemas', 'creator'])
            ->when($selectedCategoryId, fn ($query, int $catId) => $query->forCategory($catId))
            ->when($selectedStatus, fn ($query, AnnouncementStatus $status) => $query->where('status', $status->value))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        return view('admin.announcements.index', [
            'announcements' => $announcements,
            'categories' => $categories,
            'statuses' => AnnouncementStatus::cases(),
            'selectedCategoryId' => $selectedCategoryId,
            'selectedStatus' => $selectedStatus,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $orkemasList = Orkemas::query()->active()->orderBy('type')->orderBy('name')->get();

        return view('admin.announcements.form', [
            'announcement' => null,
            'categories' => $categories,
            'orkemasList' => $orkemasList,
        ]);
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $status = AnnouncementStatus::from($validated['status']);
        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('announcements/attachments', 'local');
        }

        try {
            Announcement::create([
                'created_by' => $request->user()->id,
                'orkemas_id' => $validated['orkemas_id'] ?? null,
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'content' => $validated['content'],
                'attachment_url' => $attachmentPath,
                'status' => $status,
                'published_at' => $status === AnnouncementStatus::PUBLISHED ? now() : null,
            ]);
        } catch (Throwable $e) {
            if ($attachmentPath) {
                Storage::disk('local')->delete($attachmentPath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', $status === AnnouncementStatus::PUBLISHED
                ? 'Pengumuman berhasil disimpan dan dipublikasikan.'
                : 'Pengumuman berhasil disimpan sebagai draf.');
    }

    public function edit(Announcement $announcement): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $orkemasList = Orkemas::query()
            ->orderByDesc('is_active')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('admin.announcements.form', compact('announcement', 'categories', 'orkemasList'));
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validated();
        $oldAttachmentPath = $announcement->attachment_url;
        $newAttachmentPath = null;
        $shouldDeleteOld = false;

        $data = [
            'orkemas_id' => $validated['orkemas_id'] ?? null,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
        ];

        if ($request->hasFile('attachment')) {
            $newAttachmentPath = $request->file('attachment')->store('announcements/attachments', 'local');
            $data['attachment_url'] = $newAttachmentPath;
            $shouldDeleteOld = true;
        } elseif ($request->boolean('remove_attachment')) {
            $data['attachment_url'] = null;
            $shouldDeleteOld = true;
        }

        try {
            $announcement->update($data);
        } catch (Throwable $e) {
            if ($newAttachmentPath) {
                Storage::disk('local')->delete($newAttachmentPath);
            }

            throw $e;
        }

        if ($shouldDeleteOld) {
            $this->deleteAttachmentFile($oldAttachmentPath);
        }

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Perubahan pengumuman berhasil disimpan.');
    }

    public function publish(Announcement $announcement): RedirectResponse
    {
        try {
            $announcement->publish();
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (QueryException $e) {
            if ($e->getCode() === '45000') {
                return back()->with('error', 'Hanya pengumuman berstatus Draf yang dapat dipublikasikan.');
            }

            throw $e;
        }

        return back()->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function archive(Announcement $announcement): RedirectResponse
    {
        try {
            $announcement->archive();
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (QueryException $e) {
            if ($e->getCode() === '45000') {
                return back()->with('error', 'Hanya pengumuman berstatus Dipublikasikan yang dapat diarsipkan.');
            }

            throw $e;
        }

        return back()->with('success', 'Pengumuman berhasil diarsipkan.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $attachmentPath = $announcement->attachment_url;
        $announcement->delete();
        $this->deleteAttachmentFile($attachmentPath);

        if ($this->isLocalStoragePath($attachmentPath)) {
            Storage::disk('public')->delete($attachmentPath);
        }

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function isLocalStoragePath(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        return ! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://');
    }

    private function deleteAttachmentFile(?string $path): void
    {
        if (! $this->isLocalStoragePath($path)) {
            return;
        }

        $normalized = ltrim($path, '/');

        if (Storage::disk('local')->exists($normalized)) {
            Storage::disk('local')->delete($normalized);
        }

        // Bersihkan sisa file lama bila sebelumnya tersimpan di disk public
        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}