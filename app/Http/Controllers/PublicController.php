<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\GuestWish;
use App\Models\InvitationTheme;
use App\Models\WeddingInvitation;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $themes = InvitationTheme::active()->limit(5)->get();
        return view('public.index', compact('themes'));
    }

    public function templates()
    {
        $themes     = InvitationTheme::active()->orderBy('category')->get();
        $categories = $themes->pluck('category')->unique()->sort()->values();
        return view('public.templates', compact('themes', 'categories'));
    }

    public function faq()
    {
        return view('public.faq');
    }

    public function invitation(string $code)
    {
        $invitation = WeddingInvitation::where('invitation_code', $code)
            ->with(['theme', 'wishes' => fn($q) => $q->latest()->limit(50)])
            ->firstOrFail();

        $invitation->incrementViews();

        $theme = $invitation->theme;
        $templateView = $theme ? 'invitation-templates.' . $theme->slug : 'invitation-templates.elegant-gold';

        if (!view()->exists($templateView)) {
            $templateView = 'invitation-templates.elegant-gold';
        }

        return view($templateView, compact('invitation'));
    }

    public function rsvp(Request $request, string $code)
    {
        $invitation = WeddingInvitation::where('invitation_code', $code)->firstOrFail();

        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'phone'          => 'nullable|string|max:20',
            'rsvp_status'    => 'required|in:attending,not_attending,maybe',
            'attending_count'=> 'nullable|integer|min:1|max:20',
            'message'        => 'nullable|string|max:500',
        ]);

        $guest = $invitation->guests()->where('phone', $data['phone'] ?? '')->first();

        if ($guest && $data['phone']) {
            $guest->update([
                'rsvp_status'    => $data['rsvp_status'],
                'attending_count'=> $data['attending_count'] ?? 1,
                'responded_at'   => now(),
            ]);
        } else {
            $invitation->guests()->create([
                'name'           => $data['name'],
                'phone'          => $data['phone'] ?? null,
                'rsvp_status'    => $data['rsvp_status'],
                'attending_count'=> $data['attending_count'] ?? 1,
                'responded_at'   => now(),
            ]);
        }

        if (!empty($data['message'])) {
            GuestWish::create([
                'invitation_id' => $invitation->id,
                'guest_name'    => $data['name'],
                'message'       => $data['message'],
            ]);
        }

        return redirect()->route('invitation.show', $code)
            ->with('rsvp_success', 'Terima kasih, ' . $data['name'] . '! Konfirmasi kehadiran Anda telah diterima. ðŸ’•');
    }

    public function showInvitation(string $code)
    {
        $invitation = WeddingInvitation::where('invitation_code', $code)
            ->with(['theme', 'wishes' => fn($q) => $q->latest()->limit(50)])
            ->firstOrFail();

        $invitation->incrementViews();

        $guestName = request('to', request('guest', 'Tamu Undangan'));

        $theme = $invitation->theme;
        $templateView = $theme ? 'invitation-templates.' . $theme->slug : 'invitation-templates.elegant-gold';

        if (!view()->exists($templateView)) {
            $templateView = 'invitation-templates.elegant-gold';
        }

        return view($templateView, compact('invitation', 'guestName'));
    }

    public function submitRsvp(Request $request, string $code)
    {
        return $this->rsvp($request, $code);
    }

    public function submitWish(Request $request, string $code)
    {
        $invitation = WeddingInvitation::where('invitation_code', $code)->firstOrFail();

        $data = $request->validate([
            'guest_name' => 'required|string|max:100',
            'message'    => 'required|string|max:500',
        ]);

        GuestWish::create([
            'invitation_id' => $invitation->id,
            'guest_name'    => $data['guest_name'],
            'message'       => $data['message'],
            'is_approved'   => true,
        ]);

        return redirect()->route('invitation.show', $code)
            ->with('wish_success', 'Ucapan Anda telah terkirim! Terima kasih, ' . $data['guest_name'] . ' 💕');
    }
}

