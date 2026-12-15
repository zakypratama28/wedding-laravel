<?php

namespace App\Http\Controllers;

use App\Models\AqiqahInvitation;
use App\Models\InvitationTheme;
use Illuminate\Http\Request;

class PublicAqiqahController extends Controller
{
    public function landing()
    {
        $themes = InvitationTheme::active()->event('aqiqah')->orderBy('category')->get();

        return view('public.aqiqah-landing', compact('themes'));
    }

    public function templates(Request $request)
    {
        $themes = InvitationTheme::active()->event('aqiqah')->orderBy('category')->get();
        $categories = $themes->pluck('category')->unique()->sort()->mapWithKeys(
            fn ($category) => [$category => InvitationTheme::categoryLabel($category)]
        );

        return view('public.aqiqah-templates', compact('themes', 'categories'));
    }

    public function demo(string $template)
    {
        abort_unless(in_array($template, InvitationTheme::availableTemplates('aqiqah'), true), 404);

        $invitation = new AqiqahInvitation([
            'invitation_code' => 'AQDEMO01',
            'baby_name' => 'Muhammad Rayyan',
            'baby_nickname' => 'Rayyan',
            'baby_gender' => 'L',
            'child_order' => 1,
            'baby_birth_date' => now()->subDays(20),
            'baby_birth_place' => 'Bandung',
            'father_name' => 'Ardi Pratama',
            'mother_name' => 'Salsabila Putri',
            'event_title' => 'Tasyakuran Aqiqah',
            'event_date' => now()->addDays(10),
            'event_time' => '10:00',
            'venue_name' => 'Masjid Al-Falah',
            'venue_address' => 'Jl. Contoh No. 123, Bandung',
            'venue_map_link' => 'https://maps.google.com/?q=Masjid+Al-Falah+Bandung',
            'name_meaning' => 'Rayyan berarti pemberani yang membawa kebaikan, semoga tumbuh menjadi anak yang saleh, sehat, dan membanggakan.',
            'parents_message' => 'Terima kasih telah menjadi bagian dari kebahagiaan kami. Mohon doa restu agar si kecil tumbuh sehat, cerdas, dan penuh berkah.',
            'event_notes' => "09.00 — Penyembelihan & pembagian daging aqiqah\n10.00 — Tasyakuran & doa bersama\n11.00 — Ramah tamah",
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Salsabila Putri',
            'gallery_photos' => [
                'https://images.unsplash.com/photo-1519689680058-324335c77eba?w=800',
                'https://images.unsplash.com/photo-1544126592-807ade215a0b?w=800',
                'https://images.unsplash.com/photo-1555252333-9f8e92e65df9?w=800',
                'https://images.unsplash.com/photo-1516627145497-ae6968895b74?w=800',
            ],
            'status' => 'published',
        ]);

        $invitation->setRelation('wishes', collect());
        $invitation->setRelation('guests', collect());

        $guestName = request('to', request('guest', 'Tamu Undangan'));
        $html = view('invitation-templates.aqiqah.'.$template, compact('invitation', 'guestName'))->render();

        if (! request()->boolean('clean')) {
            $notice = $this->previewNotice();
            $html = str_contains($html, '</body>')
                ? str_replace('</body>', $notice.'</body>', $html)
                : $html.$notice;
        }

        return response($html);
    }

    public function showInvitation(string $code)
    {
        $invitation = $this->findVisibleInvitation($code)
            ->load(['theme', 'wishes' => fn ($q) => $q->latest()->limit(50)]);

        $invitation->incrementViews();

        $guestName = request('to', request('guest', 'Tamu Undangan'));

        $theme = $invitation->theme;
        $template = $theme?->template_file ?: 'taman-surga';
        $templateView = 'invitation-templates.aqiqah.'.$template;

        if (! view()->exists($templateView)) {
            $templateView = 'invitation-templates.aqiqah.taman-surga';
        }

        return view($templateView, compact('invitation', 'guestName'));
    }

    public function rsvp(Request $request, string $code)
    {
        $invitation = $this->findVisibleInvitation($code);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'rsvp_status' => 'required|in:attending,not_attending,maybe',
            'attending_count' => 'nullable|integer|min:1|max:20',
            'message' => 'nullable|string|max:500',
        ]);

        $guest = $invitation->guests()->where('phone', $data['phone'] ?? '')->first();

        if ($guest && $data['phone']) {
            $guest->update([
                'rsvp_status' => $data['rsvp_status'],
                'attending_count' => $data['attending_count'] ?? 1,
                'responded_at' => now(),
            ]);
        } else {
            $invitation->guests()->create([
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
                'rsvp_status' => $data['rsvp_status'],
                'attending_count' => $data['attending_count'] ?? 1,
                'responded_at' => now(),
            ]);
        }

        if (! empty($data['message'])) {
            $invitation->wishes()->create([
                'guest_name' => $data['name'],
                'message' => $data['message'],
            ]);
        }

        return redirect()->route('aqiqah.show', $code)
            ->with('rsvp_success', 'Terima kasih, '.$data['name'].'! Konfirmasi kehadiran dan doa Anda telah diterima.');
    }

    public function submitWish(Request $request, string $code)
    {
        $invitation = $this->findVisibleInvitation($code);

        $data = $request->validate([
            'guest_name' => 'required|string|max:100',
            'message' => 'required|string|max:500',
        ]);

        $invitation->wishes()->create([
            'guest_name' => $data['guest_name'],
            'message' => $data['message'],
            'is_approved' => true,
        ]);

        return redirect()->route('aqiqah.show', $code)
            ->with('wish_success', 'Ucapan dan doa Anda telah terkirim! Terima kasih, '.$data['guest_name'].'.');
    }

    private function findVisibleInvitation(string $code): AqiqahInvitation
    {
        $invitation = AqiqahInvitation::where('invitation_code', $code)->firstOrFail();

        abort_unless(
            $invitation->status === 'published' || auth()->id() === $invitation->user_id,
            404
        );

        return $invitation;
    }

    private function previewNotice(): string
    {
        return '<div class="preview-notice" style="position:fixed;left:50%;bottom:16px;transform:translateX(-50%);z-index:2147483647;max-width:calc(100% - 32px);background:#111827;color:#fff;padding:10px 18px;border-radius:999px;font:14px/1.4 system-ui,sans-serif;text-align:center;box-shadow:0 8px 24px rgba(0,0,0,.25)">Mode Pratinjau — formulir dinonaktifkan</div>'
            .'<script>document.querySelectorAll("form").forEach(function (form) { form.addEventListener("submit", function (event) { event.preventDefault(); }); });</script>';
    }
}
