<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WeddingInvitation;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $invitations = WeddingInvitation::with('user', 'theme')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->withCount('guests')
            ->latest()->paginate(15)->withQueryString();

        return view('admin.invitations.index', compact('invitations', 'status'));
    }

    public function show(WeddingInvitation $invitation)
    {
        $invitation->load('user', 'theme', 'guests');

        return view('admin.invitations.show', compact('invitation'));
    }

    public function destroy(WeddingInvitation $invitation)
    {
        $invitation->delete();

        return redirect()->route('admin.invitations.index')
            ->with('success', 'Undangan berhasil dihapus.');
    }
}
