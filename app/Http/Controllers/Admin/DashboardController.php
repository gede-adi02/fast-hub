<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AspirationStatus;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Aspiration;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Orkemas;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'orkemas_active' => Orkemas::query()->active()->count(),
            'orkemas_total' => Orkemas::query()->count(),
            'users_active' => User::query()->users()->active()->count(),
            'admins_active' => User::query()->admins()->active()->count(),
            'announcements_published' => Announcement::query()->published()->count(),
            'announcements_draft' => Announcement::query()->draft()->count(),
            'events_upcoming' => Event::query()->published()->upcoming()->count(),
            'registrations_pending' => EventRegistration::query()->pending()->count(),
            'aspirations_open' => Aspiration::query()
                ->whereIn('status', [AspirationStatus::PENDING->value, AspirationStatus::IN_REVIEW->value])
                ->count(),
        ];

        $pendingRegistrations = EventRegistration::query()
            ->pending()
            ->with(['user', 'event.orkemas'])
            ->latest('registered_at')
            ->limit(5)
            ->get();

        $pendingAspirations = Aspiration::query()
            ->pending()
            ->with(['user', 'orkemas'])
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingRegistrations', 'pendingAspirations'));
    }
}