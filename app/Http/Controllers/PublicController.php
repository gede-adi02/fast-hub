<?php

namespace App\Http\Controllers;

use App\Enums\AnnouncementStatus;
use App\Enums\EventStatus;
use App\Enums\OrkemasType;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Orkemas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $latestAnnouncements = Announcement::query()
            ->published()
            ->with(['category', 'orkemas'])
            ->latest('published_at')
            ->limit(5)
            ->get();

        $upcomingEvents = Event::query()
            ->published()
            ->upcoming()
            ->with('orkemas')
            ->withCount('confirmedRegistrations')
            ->orderBy('event_date')
            ->limit(4)
            ->get();

        $orkemasCounts = Orkemas::query()
            ->active()
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return view('public.home', compact(
            'latestAnnouncements',
            'upcomingEvents',
            'orkemasCounts'
        ));
    }

    public function orkemasIndex(Request $request): View
    {
        $selectedType = OrkemasType::tryFrom(strtoupper((string) $request->query('type', '')));
        $search = trim((string) $request->query('q', ''));

        $orkemasList = Orkemas::query()
            ->active()
            ->withCount('activeMembers')
            ->when($selectedType, fn ($query, OrkemasType $type) => $query->ofType($type))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('abbreviation', 'like', "%{$search}%");
                });
            })
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('public.orkemas.index', [
            'orkemasList' => $orkemasList,
            'types' => OrkemasType::cases(),
            'selectedType' => $selectedType,
            'search' => $search,
        ]);
    }

    public function orkemasShow(Orkemas $orkemas): View
    {
        abort_unless($orkemas->is_active, 404);

        $orkemas->load([
            'activeMembers' => fn ($query) => $query
                ->with('user')
                ->orderByDesc('period_year')
                ->orderBy('position'),
        ]);

        $membersByPeriod = $orkemas->activeMembers
            ->groupBy('period_year')
            ->sortKeysDesc();

        $recentAnnouncements = $orkemas->announcements()
            ->published()
            ->with('category')
            ->latest('published_at')
            ->limit(4)
            ->get();

        $upcomingEvents = $orkemas->events()
            ->published()
            ->upcoming()
            ->withCount('confirmedRegistrations')
            ->orderBy('event_date')
            ->limit(4)
            ->get();

        return view('public.orkemas.show', compact(
            'orkemas',
            'membersByPeriod',
            'recentAnnouncements',
            'upcomingEvents'
        ));
    }

    public function announcementsIndex(Request $request): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $selectedSlug = trim((string) $request->query('category', ''));
        $search = trim((string) $request->query('q', ''));

        $selectedCategory = $selectedSlug !== ''
            ? $categories->firstWhere('slug', $selectedSlug)
            : null;

        $announcements = Announcement::query()
            ->published()
            ->with(['category', 'orkemas'])
            ->when($selectedCategory, fn ($query, Category $cat) => $query->forCategory($cat->id))
            ->when($selectedSlug !== '' && ! $selectedCategory, fn ($query) => $query->whereRaw('1 = 0'))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('public.announcements.index', compact(
            'announcements',
            'categories',
            'selectedCategory',
            'selectedSlug',
            'search'
        ));
    }

    public function announcementsShow(Announcement $announcement): View
    {
        abort_unless($announcement->status === AnnouncementStatus::PUBLISHED, 404);

        $announcement->load(['category', 'orkemas', 'creator']);

        $relatedAnnouncements = Announcement::query()
            ->published()
            ->where('category_id', $announcement->category_id)
            ->whereKeyNot($announcement->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.announcements.show', compact('announcement', 'relatedAnnouncements'));
    }

    public function eventsIndex(Request $request): View
    {
        $timeFilter = (string) $request->query('waktu', 'semua');

        $events = Event::query()
            ->published()
            ->with('orkemas')
            ->withCount('confirmedRegistrations')
            ->when($timeFilter === 'mendatang', fn ($query) => $query->where('event_date', '>', now()))
            ->when($timeFilter === 'selesai', fn ($query) => $query->where('event_date', '<=', now()))
            ->orderByRaw('CASE WHEN event_date > ? THEN 0 ELSE 1 END', [now()])
            ->orderBy('event_date')
            ->paginate(9)
            ->withQueryString();

        return view('public.events.index', compact('events', 'timeFilter'));
    }

    public function eventsShow(Request $request, Event $event): View
    {
        abort_unless($event->status === EventStatus::PUBLISHED, 404);

        $event->load(['orkemas', 'creator']);
        $event->loadCount('confirmedRegistrations');

        $userRegistration = null;
        if ($request->user()?->isUser()) {
            $userRegistration = EventRegistration::query()
                ->where('event_id', $event->id)
                ->where('user_id', $request->user()->id)
                ->first();
        }

        return view('public.events.show', compact('event', 'userRegistration'));
    }
}