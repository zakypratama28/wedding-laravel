<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WeddingInvitation;
use App\Models\InvitationTheme;
use App\Models\Guest;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'           => User::customers()->count(),
            'new_users_today'       => User::customers()->whereDate('created_at', today())->count(),
            'total_invitations'     => WeddingInvitation::count(),
            'published_invitations' => WeddingInvitation::published()->count(),
            'total_themes'          => InvitationTheme::count(),
            'total_guests'          => Guest::count(),
        ];

        $recentUsers = User::customers()->with('role')->latest()->limit(5)->get();
        $recentInvitations = WeddingInvitation::with('user','theme')->latest()->limit(5)->get();
        $recentLogs  = ActivityLog::with('user')->latest()->limit(10)->get();

        $regStats = User::customers()
            ->where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')->orderBy('date')->get();

        return view('admin.dashboard', compact('stats','recentUsers','recentInvitations','recentLogs','regStats'));
    }
}
