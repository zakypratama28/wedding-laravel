<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AqiqahInvitation;
use App\Models\Guest;
use App\Models\WeddingInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RsvpController extends Controller
{
    public function index()
    {
        $type = request('type') === 'aqiqah' ? 'aqiqah' : 'wedding';

        $invitations = $type === 'aqiqah'
            ? AqiqahInvitation::where('user_id', Auth::id())->get()
            : WeddingInvitation::where('user_id', Auth::id())->get();

        $invitationId = request('invitation_id', $invitations->first()?->id);
        $invitation = $invitations->find($invitationId);

        $guests = $invitation
            ? $invitation->guests()->latest()->paginate(20)->withQueryString()
            : collect();

        $stats = $invitation ? [
            'total' => $invitation->guests()->count(),
            'attending' => $invitation->guests()->attending()->count(),
            'not_attending' => $invitation->guests()->notAttending()->count(),
            'pending' => $invitation->guests()->pending()->count(),
        ] : [];

        return view('dashboard.rsvp.index', compact('type', 'invitations', 'invitation', 'guests', 'stats'));
    }

    public function update(Request $request, Guest $guest)
    {
        $invitation = $guest->invitable;
        abort_if(! $invitation || $invitation->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'rsvp_status' => 'required|in:pending,attending,not_attending,maybe',
            'attending_count' => 'nullable|integer|min:0|max:20',
        ]);

        $guest->update([
            'rsvp_status' => $data['rsvp_status'],
            'attending_count' => $data['attending_count'] ?? $guest->attending_count,
            'responded_at' => now(),
        ]);

        $type = $invitation instanceof AqiqahInvitation ? 'aqiqah' : 'wedding';

        return redirect()->route('dashboard.rsvp.index', ['type' => $type, 'invitation_id' => $invitation->id])
            ->with('success', 'Status RSVP berhasil diperbarui!');
    }
}
