<?php

namespace Tests\Feature;

use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PixelArtGameTest extends TestCase
{
    use RefreshDatabase;

    private function publishedInvitation(): WeddingInvitation
    {
        $role = Role::firstOrCreate(['name' => 'customer']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $theme = InvitationTheme::where('slug', 'pixel-art-game')->firstOrFail();

        return WeddingInvitation::create([
            'user_id' => $user->id,
            'theme_id' => $theme->id,
            'bride_name' => 'Nadia Putri',
            'groom_name' => 'Bagas Saputra',
            'wedding_date' => '2027-02-14',
            'wedding_time' => '11:00',
            'akad_date' => '2027-02-14',
            'akad_time' => '08:00',
            'venue_name' => 'Gedung Serbaguna',
            'venue_address' => 'Jl. Melati No. 2, Bandung',
            'venue_map_link' => 'https://maps.google.com/?q=Bandung',
            'bank_name' => 'BRI',
            'bank_account_number' => '0099887766',
            'bank_account_name' => 'Bagas Saputra',
            'status' => 'published',
        ]);
    }

    public function test_demo_renders_exact_pixel_art_game_content(): void
    {
        $this->get(route('invitation.demo', 'pixel-art-game'))
            ->assertOk()
            ->assertSee('Pixel Game')
            ->assertSee('DIMAS &amp; ELSA', false)
            ->assertSee('loading-screen', false)
            ->assertSee('char-select-screen', false)
            ->assertSee('game-canvas', false)
            ->assertSee('Dimas Pratama, S.Kom')
            ->assertSee('Elsa Maharani, S.Pd')
            ->assertSee('Grand Ballroom Taman Melati')
            ->assertSee('Pertemuan Pertama')
            ->assertSee('Totebag Eksklusif')
            ->assertSee('Coaster Kayu Ukir')
            ->assertDontSee('"demo":false', false);
    }

    public function test_live_invitation_uses_its_own_data(): void
    {
        $invitation = $this->publishedInvitation();

        $this->get(route('invitation.show', ['code' => $invitation->invitation_code, 'to' => 'Rina']))
            ->assertOk()
            ->assertSee('BAGAS SAPUTRA &amp; NADIA PUTRI', false)
            ->assertSee('Bagas Saputra')
            ->assertSee('Nadia Putri')
            ->assertSee('Gedung Serbaguna')
            ->assertSee('Jl. Melati No. 2, Bandung')
            ->assertSee('Minggu, 14 Februari 2027')
            ->assertSee('BRI')
            ->assertSee('Rina')
            ->assertSee('"demo":false', false)
            ->assertDontSee('Grand Ballroom Taman Melati');
    }

    public function test_live_invitation_includes_guest_wishes_and_token_urls(): void
    {
        $invitation = $this->publishedInvitation();
        $invitation->wishes()->create([
            'guest_name' => 'Sinta',
            'message' => 'Selamat menempuh hidup baru!',
            'is_approved' => true,
        ]);

        $response = $this->get(route('invitation.show', ['code' => $invitation->invitation_code, 'token' => 'tok-art-123']))
            ->assertOk()
            ->assertSee('Selamat menempuh hidup baru!')
            ->assertSee('tok-art-123')
            ->assertSee('\/v\/'.$invitation->invitation_code.'\/game\/state', false)
            ->assertSee('\/v\/'.$invitation->invitation_code.'\/game\/spin', false);

        $response->assertSee('\/v\/'.$invitation->invitation_code.'\/rsvp', false);
    }
}
