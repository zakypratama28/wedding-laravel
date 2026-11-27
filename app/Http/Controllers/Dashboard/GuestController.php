<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\WeddingInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    private function authorizeInvitation(WeddingInvitation $invitation): void
    {
        abort_if($invitation->user_id !== Auth::id(), 403);
    }

    public function index(WeddingInvitation $invitation)
    {
        $this->authorizeInvitation($invitation);
        $guests = $invitation->guests()->latest()->paginate(20);
        return view('dashboard.guests.index', compact('invitation', 'guests'));
    }

    public function store(Request $request, WeddingInvitation $invitation)
    {
        $this->authorizeInvitation($invitation);

        $data = $request->validate([
            'name'            => 'required|string|max:100',
            'email'           => 'nullable|email|max:100',
            'phone'           => 'nullable|string|max:20',
            'address'         => 'nullable|string',
            'attending_count' => 'nullable|integer|min:1|max:20',
        ], ['name.required' => 'Nama tamu wajib diisi.']);

        $data['invitation_id']   = $invitation->id;
        $data['attending_count'] = $data['attending_count'] ?? 1;

        Guest::create($data);

        return redirect()->route('dashboard.guests.index', $invitation)
            ->with('success', 'Tamu berhasil ditambahkan!');
    }

    public function update(Request $request, WeddingInvitation $invitation, Guest $guest)
    {
        $this->authorizeInvitation($invitation);
        abort_unless($guest->invitation_id === $invitation->id, 404);

        $data = $request->validate([
            'name'            => 'required|string|max:100',
            'email'           => 'nullable|email|max:100',
            'phone'           => 'nullable|string|max:20',
            'address'         => 'nullable|string',
            'attending_count' => 'nullable|integer|min:1|max:20',
        ]);

        $guest->update($data);

        return redirect()->route('dashboard.guests.index', $invitation)
            ->with('success', 'Data tamu berhasil diperbarui!');
    }

    public function destroy(Guest $guest)
    {
        $invitation = $guest->invitation;
        abort_if($invitation->user_id !== Auth::id(), 403);
        $guest->delete();
        return redirect()->route('dashboard.guests.index', $invitation)
            ->with('success', 'Tamu berhasil dihapus.');
    }
}
