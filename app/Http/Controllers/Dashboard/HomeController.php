<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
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
        $invitationIds = $invitations->pluck('id');

        $stats = [
            'total_invitations' => $invitations->count(),
            'total_guests' => Guest::whereIn('invitation_id', $invitationIds)->count(),
            'rsvp_attending' => Guest::whereIn('invitation_id', $invitationIds)->attending()->count(),
            'rsvp_pending' => Guest::whereIn('invitation_id', $invitationIds)->pending()->count(),
            'total_views' => $invitations->sum('views_count'),
        ];

        $mainInvitation = $invitations->first();

        $recentRsvps = Guest::whereIn('invitation_id', $invitationIds)
            ->whereNotNull('responded_at')
            ->with('invitation')
            ->latest('responded_at')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('user', 'invitations', 'stats', 'mainInvitation', 'recentRsvps'));
    }
}
