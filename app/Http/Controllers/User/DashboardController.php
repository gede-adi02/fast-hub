<?php

namespace App\Http\Controllers\User;

use App\Enums\AspirationStatus;
use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $activeRegistrationsCount = $user->eventRegistrations()
            ->whereIn('status', [
                RegistrationStatus::PENDING->value,
                RegistrationStatus::CONFIRMED->value,
            ])
            ->count();

        $confirmedRegistrationsCount = $user->eventRegistrations()
            ->confirmed()
            ->count();

        $openAspirationsCount = $user->aspirations()
            ->whereIn('status', [
                AspirationStatus::PENDING->value,
                AspirationStatus::IN_REVIEW->value,
            ])
            ->count();

        $recentRegistrations = $user->eventRegistrations()
            ->with(['event.orkemas'])
            ->latest('registered_at')
            ->limit(4)
            ->get();

        $recentAspirations = $user->aspirations()
            ->with('orkemas')
            ->latest('created_at')
            ->limit(3)
            ->get();

        $activeMemberships = $user->orkemasMemberships()
            ->active()
            ->with('orkemas')
            ->orderByDesc('period_year')
            ->get();

        return view('user.dashboard', compact(
            'user',
            'activeRegistrationsCount',
            'confirmedRegistrationsCount',
            'openAspirationsCount',
            'recentRegistrations',
            'recentAspirations',
            'activeMemberships'
        ));
    }
}