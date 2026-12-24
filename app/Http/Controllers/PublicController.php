<?php

namespace App\Http\Controllers;

use App\Models\InvitationTheme;
use App\Models\WeddingInvitation;
use App\Services\WeddingGameData;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $themes = InvitationTheme::active()->event('wedding')->latest('id')->limit(5)->get();
        $aqiqahThemes = InvitationTheme::active()->event('aqiqah')->orderBy('category')->limit(5)->get();

        $stats = [
            'templates' => InvitationTheme::active()->count(),
            'invitations' => WeddingInvitation::count() + \App\Models\AqiqahInvitation::count(),
            'guests' => \App\Models\Guest::count(),
        ];

        return view('public.index', compact('themes', 'aqiqahThemes', 'stats'));
    }

    public function templates()
    {
        $themes = InvitationTheme::active()->event('wedding')->orderBy('category')->get();
        $categories = $themes->pluck('category')->unique()->sort()->mapWithKeys(
            fn ($category) => [$category => InvitationTheme::categoryLabel($category)]
        );

        return view('public.templates', compact('themes', 'categories'));
    }

    public function faq()
    {
        return view('public.faq');
    }

    public function legacyDemo(Request $request)
    {
        return redirect()->route('invitation.demo', ['template' => 'romance-heritage'] + $request->query());
    }

    public function legacyModernGeometric(Request $request)
    {
        return redirect()->route('invitation.demo', ['template' => 'tayang-perdana'] + $request->query());
    }

    public function legacyTimelessSnapshot(Request $request)
    {
        return redirect()->route('invitation.demo', ['template' => 'majestic-prada'] + $request->query());
    }

    public function legacyMinimalistWhite(Request $request)
    {
        return redirect()->route('invitation.demo', ['template' => 'elegant-minimalist'] + $request->query());
    }

    public function legacyNavyElegance(Request $request)
    {
        return redirect()->route('invitation.demo', ['template' => 'timeless-noir'] + $request->query());
    }

    public function legacySageGreen(Request $request)
    {
        return redirect()->route('invitation.demo', ['template' => 'olan-krem'] + $request->query());
    }

    public function demo(string $template)
    {
        abort_unless(in_array($template, InvitationTheme::availableTemplates(), true), 404);

        $invitation = new WeddingInvitation([
            'invitation_code' => 'DEMO0001',
            'bride_name' => 'Ayu Lestari',
            'bride_father' => 'Sutrisno',
            'bride_mother' => 'Ratna',
            'bride_instagram' => 'ayu.lestari',
            'groom_name' => 'Raka Pratama',
            'groom_father' => 'Hartono',
            'groom_mother' => 'Dewi',
            'groom_instagram' => 'raka.pratama',
            'wedding_date' => now()->addMonths(3),
            'wedding_time' => '10:00',
            'akad_date' => now()->addMonths(3),
            'akad_time' => '08:00',
            'venue_name' => 'The Grand Ballroom',
            'venue_address' => 'Jl. Contoh No. 123, Jakarta',
            'venue_map_link' => 'https://maps.google.com/?q=Monas',
            'reception_venue' => 'The Grand Ballroom',
            'reception_address' => 'Jl. Contoh No. 123, Jakarta',
            'love_story' => 'Kami bertemu di bangku kuliah, tumbuh bersama, dan memilih untuk melangkah bersama.',
            'adat_notes' => [
                'traditional-javanese' => "Siraman — dua hari sebelum akad, 09.00 WIB\nMidodareni — malam sebelum akad, 19.00 WIB\nPanggih — setelah akad nikah",
                'basic-bugis' => "Mappacci — malam sebelum akad, 19.00 WITA\nMappenre Botting — pagi hari akad, 09.00 WITA\nTudang Sipulung — setelah resepsi",
            ][$template] ?? null,
            'love_story_milestones' => [
                [
                    'title' => 'Pertama Bertemu',
                    'date' => '2019',
                    'description' => 'Bertemu di kampus.',
                    'photo' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=600',
                ],
                [
                    'title' => 'Mulai Menjalin',
                    'date' => '2021',
                    'description' => 'Memutuskan untuk bersama.',
                    'photo' => 'https://images.unsplash.com/photo-1529636798458-92182e662485?w=600',
                ],
                [
                    'title' => 'Lamaran',
                    'date' => '2025',
                    'description' => 'Melamar di depan keluarga.',
                    'photo' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600',
                ],
            ],
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Ayu Lestari',
            'gallery_photos' => [],
            'status' => 'published',
        ]);

        $invitation->setRelation('wishes', collect());
        $invitation->setRelation('guests', collect());

        if ($template === 'pixel-love-story') {
            $gameConfig = WeddingGameData::config();
            $couple = $gameConfig['couple'] ?? [];
            $invitation->fill([
                'bride_name' => $couple['bride_name'] ?? 'Elsa',
                'groom_name' => $couple['groom_name'] ?? 'Dimas',
                'bride_father' => $couple['bride_parents']['father'] ?? 'Bapak [ISI]',
                'bride_mother' => $couple['bride_parents']['mother'] ?? 'Ibu [ISI]',
                'groom_father' => $couple['groom_parents']['father'] ?? 'Bapak [ISI]',
                'groom_mother' => $couple['groom_parents']['mother'] ?? 'Ibu [ISI]',
                'bank_account_name' => $couple['bride_name'] ?? 'Elsa',
            ]);
        }

        $guestName = request('to', request('guest', 'Tamu Undangan'));
        $html = view('invitation-templates.'.$template, compact('invitation', 'guestName') + ['isDemo' => true])->render();

        if (! request()->boolean('clean')) {
            $notice = $this->previewNotice();
            $html = str_contains($html, '</body>')
                ? str_replace('</body>', $notice.'</body>', $html)
                : $html.$notice;
        }

        return response($html);
    }

    private function previewNotice(): string
    {
        return '<div class="preview-notice" style="position:fixed;left:50%;bottom:16px;transform:translateX(-50%);z-index:2147483647;max-width:calc(100% - 32px);background:#111827;color:#fff;padding:10px 18px;border-radius:999px;font:14px/1.4 system-ui,sans-serif;text-align:center;box-shadow:0 8px 24px rgba(0,0,0,.25)">Mode Pratinjau — formulir dinonaktifkan</div>'
            .'<script>document.querySelectorAll("form").forEach(function (form) { form.addEventListener("submit", function (event) { event.preventDefault(); }); });</script>';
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

        return redirect()->route('invitation.show', $code)
            ->with('rsvp_success', 'Terima kasih, '.$data['name'].'! Konfirmasi kehadiran Anda telah diterima. ðŸ’•');
    }

    public function showInvitation(string $code)
    {
        $invitation = $this->findVisibleInvitation($code)
            ->load(['theme', 'wishes' => fn ($q) => $q->latest()->limit(50)]);

        $invitation->incrementViews();

        $guestName = request('to', request('guest', 'Tamu Undangan'));

        $theme = $invitation->theme;
        $template = $theme?->template_file ?: $theme?->slug ?: 'elegant-gold';
        $templateView = 'invitation-templates.'.$template;

        if (! view()->exists($templateView)) {
            $templateView = 'invitation-templates.elegant-gold';
        }

        return view($templateView, compact('invitation', 'guestName') + ['isDemo' => false]);
    }

    public function submitRsvp(Request $request, string $code)
    {
        return $this->rsvp($request, $code);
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

        return redirect()->route('invitation.show', $code)
            ->with('wish_success', 'Ucapan Anda telah terkirim! Terima kasih, '.$data['guest_name'].' 💕');
    }

    private function findVisibleInvitation(string $code): WeddingInvitation
    {
        $invitation = WeddingInvitation::where('invitation_code', $code)->firstOrFail();

        abort_unless(
            $invitation->status === 'published' || auth()->id() === $invitation->user_id,
            404
        );

        return $invitation;
    }
}
