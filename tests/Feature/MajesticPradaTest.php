<?php

namespace Tests\Feature;

use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MajesticPradaTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_renders_majestic_prada_cover_and_sections(): void
    {
        $this->get(route('invitation.demo', 'majestic-prada'))
            ->assertOk()
            ->assertSee('Majestic Prada')
            ->assertSee('majestic-prada-theme', false)
            ->assertSee('data-cover-door', false)
            ->assertSee('theme-section-opening', false)
            ->assertSee('theme-section-couple', false)
            ->assertSee('theme-section-event', false)
            ->assertSee('theme-section-countdown', false)
            ->assertSee('theme-section-gallery', false)
            ->assertSee('theme-section-story', false)
            ->assertSee('theme-section-photobooth', false)
            ->assertSee('theme-section-gift', false)
            ->assertSee('theme-section-wishes', false)
            ->assertSee('theme-section-turut-mengundang', false)
            ->assertSee('theme-section-closing', false)
            ->assertSee('Gift Registry')
            ->assertSee('Virtual Photobooth')
            ->assertSee('Together With')
            ->assertSee('name="rsvp_status"', false)
            ->assertDontSee('name="phone"', false)
            ->assertSee('A-Thousand-Years-The-Piano-Guys.m4a', false)
            ->assertSee('door-top-v1.webp', false)
            ->assertSee('scene-lacquer-v1.webp', false);
    }

    public function test_old_timeless_snapshot_demo_redirects_to_majestic_prada(): void
    {
        $this->get('/demo/timeless-snapshot')->assertRedirect('/demo/majestic-prada');
    }

    public function test_invitation_renders_wishes_and_accepts_rsvp(): void
    {
        $role = Role::firstOrCreate(['name' => 'customer']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $theme = InvitationTheme::create([
            'name' => 'Majestic Prada',
            'slug' => 'majestic-prada',
            'category' => 'traditional',
            'template_file' => 'majestic-prada',
            'is_active' => true,
        ]);

        $invitation = WeddingInvitation::create([
            'user_id' => $user->id,
            'theme_id' => $theme->id,
            'bride_name' => 'Ayu Lestari',
            'groom_name' => 'Raka Pratama',
            'wedding_date' => '2027-03-07',
            'wedding_time' => '10:00:00',
            'venue_name' => 'The Grand Ballroom',
            'venue_address' => 'Jl. Contoh No. 123',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Ayu Lestari',
            'status' => 'published',
        ]);

        $invitation->wishes()->create([
            'guest_name' => 'Zaky',
            'message' => 'Selamat menempuh hidup baru.',
        ]);

        $this->get(route('invitation.show', $invitation->invitation_code))
            ->assertOk()
            ->assertSee('Zaky')
            ->assertSee('Selamat menempuh hidup baru.')
            ->assertSee('1234567890')
            ->assertSee('bca.png', false);

        $this->post(route('invitation.rsvp', $invitation->invitation_code), [
            'name' => 'Tamu Test',
            'rsvp_status' => 'attending',
            'attending_count' => 1,
            'message' => 'Selamat ya!',
        ])->assertRedirect(route('invitation.show', $invitation->invitation_code));

        $this->assertDatabaseHas('guests', [
            'invitation_id' => $invitation->id,
            'name' => 'Tamu Test',
            'rsvp_status' => 'attending',
        ]);

        $this->assertDatabaseHas('guest_wishes', [
            'invitation_id' => $invitation->id,
            'guest_name' => 'Tamu Test',
            'message' => 'Selamat ya!',
        ]);
    }
}
