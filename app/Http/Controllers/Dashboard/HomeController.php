<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\WeddingInvitation;
use App\Models\Guest;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user        = Auth::user();
        $invitations = WeddingInvitation::where('user_id', $user->id)
                         ->with('theme')->latest()->get();

        $stats = [
            'total_invitations' => $invitations->count(),
            'total_guests'      => Guest::whereIn('invitation_id', $invitations->pluck('id'))->count(),
            'rsvp_attending'    => Guest::whereIn('invitation_id', $invitations->pluck('id'))->attending()->count(),
            'rsvp_pending'      => Guest::whereIn('invitation_id', $invitations->pluck('id'))->pending()->count(),
            'total_views'       => $invitations->sum('views_count'),
        ];

        $mainInvitation = $invitations->first();

        return view('dashboard.index', compact('user', 'invitations', 'stats', 'mainInvitation'));
    }
}
