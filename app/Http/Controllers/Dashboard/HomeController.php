<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AqiqahInvitation;
use App\Models\Guest;
use App\Models\WeddingInvitation;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $invitations = WeddingInvitation::where('user_id', $user->id)
            ->with('theme')->latest()->get();
        $aqiqahInvitations = AqiqahInvitation::where('user_id', $user->id)
            ->with('theme')->latest()->get();

        $weddingIds = $invitations->pluck('id');
        $aqiqahIds = $aqiqahInvitations->pluck('id');

        $guestQuery = fn () => Guest::query()->where(function ($q) use ($weddingIds, $aqiqahIds) {
            $q->where(fn ($q2) => $q2->where('invitable_type', WeddingInvitation::class)->whereIn('invitable_id', $weddingIds))
                ->orWhere(fn ($q2) => $q2->where('invitable_type', AqiqahInvitation::class)->whereIn('invitable_id', $aqiqahIds));
        });

        $weddingStats = [
            'total_invitations' => $invitations->count(),
            'total_guests' => $guestQuery()->where('invitable_type', WeddingInvitation::class)->count(),
            'rsvp_attending' => $guestQuery()->where('invitable_type', WeddingInvitation::class)->attending()->count(),
            'total_views' => $invitations->sum('views_count'),
        ];

        $aqiqahStats = [
            'total_invitations' => $aqiqahInvitations->count(),
            'total_guests' => $guestQuery()->where('invitable_type', AqiqahInvitation::class)->count(),
            'rsvp_attending' => $guestQuery()->where('invitable_type', AqiqahInvitation::class)->attending()->count(),
            'total_views' => $aqiqahInvitations->sum('views_count'),
        ];

        $stats = [
            'total_invitations' => $weddingStats['total_invitations'] + $aqiqahStats['total_invitations'],
            'total_guests' => $guestQuery()->count(),
            'rsvp_attending' => $guestQuery()->attending()->count(),
            'rsvp_pending' => $guestQuery()->pending()->count(),
            'total_views' => $weddingStats['total_views'] + $aqiqahStats['total_views'],
        ];

        $mainInvitation = $invitations->first();

        $recentRsvps = $guestQuery()
            ->whereNotNull('responded_at')
            ->with('invitable')
            ->latest('responded_at')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'user', 'invitations', 'aqiqahInvitations', 'stats', 'weddingStats', 'aqiqahStats', 'mainInvitation', 'recentRsvps'
        ));
    }
}
