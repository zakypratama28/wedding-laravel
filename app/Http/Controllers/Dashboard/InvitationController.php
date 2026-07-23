<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\WeddingInvitation;
use App\Models\InvitationTheme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvitationController extends Controller
{
    public function index()
    {
        $invitations = WeddingInvitation::where('user_id', Auth::id())
            ->with('theme')->latest()->paginate(10);
        return view('dashboard.invitations.index', compact('invitations'));
    }

    public function create()
    {
        $themes = InvitationTheme::active()->orderBy('name')->get();
        return view('dashboard.invitations.create', compact('themes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bride_name'      => 'required|string|max:100',
            'groom_name'      => 'required|string|max:100',
            'bride_father'    => 'nullable|string|max:100',
            'bride_mother'    => 'nullable|string|max:100',
            'groom_father'    => 'nullable|string|max:100',
            'groom_mother'    => 'nullable|string|max:100',
            'wedding_date'    => 'nullable|date',
            'wedding_time'    => 'nullable|date_format:H:i',
            'akad_date'       => 'nullable|date',
            'akad_time'       => 'nullable|date_format:H:i',
            'venue_name'      => 'nullable|string|max:255',
            'venue_address'   => 'nullable|string',
            'venue_map_link'  => 'nullable|url|max:500',
            'reception_venue' => 'nullable|string|max:255',
            'love_story'      => 'nullable|string',
            'theme_id'        => 'nullable|exists:invitation_themes,id',
        ], [
            'bride_name.required' => 'Nama mempelai wanita wajib diisi.',
            'groom_name.required' => 'Nama mempelai pria wajib diisi.',
        ]);

        $data['user_id'] = Auth::id();
        $data['status']  = 'draft';

        $invitation = WeddingInvitation::create($data);

        return redirect()->route('dashboard.invitations.edit', $invitation)
            ->with('success', 'Undangan berhasil dibuat!');
    }

    public function edit(WeddingInvitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);
        $themes = InvitationTheme::active()->orderBy('name')->get();
        return view('dashboard.invitations.edit', compact('invitation', 'themes'));
    }

    public function update(Request $request, WeddingInvitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'bride_name'        => 'required|string|max:100',
            'groom_name'        => 'required|string|max:100',
            'bride_father'      => 'nullable|string|max:100',
            'bride_mother'      => 'nullable|string|max:100',
            'groom_father'      => 'nullable|string|max:100',
            'groom_mother'      => 'nullable|string|max:100',
            'wedding_date'      => 'nullable|date',
            'wedding_time'      => 'nullable|date_format:H:i',
            'akad_date'         => 'nullable|date',
            'akad_time'         => 'nullable|date_format:H:i',
            'venue_name'        => 'nullable|string|max:255',
            'venue_address'     => 'nullable|string',
            'venue_map_link'    => 'nullable|url|max:500',
            'reception_venue'   => 'nullable|string|max:255',
            'reception_address' => 'nullable|string',
            'love_story'        => 'nullable|string',
            'theme_id'          => 'nullable|exists:invitation_themes,id',
            'status'            => 'in:draft,published',
        ]);

        $invitation->update($data);

        return redirect()->route('dashboard.invitations.edit', $invitation)
            ->with('success', 'Undangan berhasil diperbarui!');
    }

    public function destroy(WeddingInvitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);
        $invitation->delete();
        return redirect()->route('dashboard.invitations.index')
            ->with('success', 'Undangan berhasil dihapus.');
    }
}
