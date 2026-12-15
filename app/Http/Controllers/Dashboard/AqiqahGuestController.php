<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AqiqahInvitation;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AqiqahGuestController extends Controller
{
    private function authorizeInvitation(AqiqahInvitation $invitation): void
    {
        abort_if($invitation->user_id !== Auth::id(), 403);
    }

    public function index(AqiqahInvitation $aqiqah)
    {
        $this->authorizeInvitation($aqiqah);
        $invitation = $aqiqah;
        $guests = $aqiqah->guests()->latest()->paginate(20);

        return view('dashboard.guests.index', compact('invitation', 'guests'));
    }

    public function store(Request $request, AqiqahInvitation $aqiqah)
    {
        $this->authorizeInvitation($aqiqah);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'attending_count' => 'nullable|integer|min:1|max:20',
        ], ['name.required' => 'Nama tamu wajib diisi.']);

        $data['attending_count'] = $data['attending_count'] ?? 1;

        $aqiqah->guests()->create($data);

        return redirect()->route('dashboard.aqiqah.guests.index', $aqiqah)
            ->with('success', 'Tamu berhasil ditambahkan!');
    }

    public function update(Request $request, AqiqahInvitation $aqiqah, Guest $guest)
    {
        $this->authorizeInvitation($aqiqah);
        abort_unless($guest->invitable_type === AqiqahInvitation::class && $guest->invitable_id === $aqiqah->id, 404);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'attending_count' => 'nullable|integer|min:1|max:20',
        ]);

        $guest->update($data);

        return redirect()->route('dashboard.aqiqah.guests.index', $aqiqah)
            ->with('success', 'Data tamu berhasil diperbarui!');
    }
}
