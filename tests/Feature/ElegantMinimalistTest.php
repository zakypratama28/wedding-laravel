<?php

namespace Tests\Feature;

use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElegantMinimalistTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_renders_elegant_minimalist_cover_and_sections(): void
    {
        $this->get(route('invitation.demo', 'elegant-minimalist'))
            ->assertOk()
            ->assertSee('Elegant Minimalist')
            ->assertSee('ambre-calla-theme', false)
            ->assertSee('ac-cover', false)
            ->assertSee('calla-corner-top-left-v1.webp', false)
            ->assertSee('assets/themes/elegant-minimalist/css/theme.css', false)
            ->assertSee('theme-section-opening', false)
            ->assertSee('theme-section-quote', false)
            ->assertSee('theme-section-couple', false)
            ->assertSee('theme-section-event', false)
            ->assertSee('theme-section-countdown', false)
            ->assertSee('theme-section-gallery', false)
            ->assertSee('theme-section-story', false)
            ->assertSee('theme-section-gift', false)
            ->assertSee('theme-section-wishes', false)
            ->assertSee('theme-section-turut-mengundang', false)
            ->assertSee('theme-section-closing', false)
            ->assertDontSee('theme-section-photobooth', false)
            ->assertSee('Gift Registry')
            ->assertSee('Together With')
            ->assertSee('name="phone"', false)
            ->assertSee('name="rsvp_status"', false)
            ->assertSee('A-Thousand-Years-The-Piano-Guys.m4a', false);
    }

    public function test_old_minimalist_white_demo_redirects_to_elegant_minimalist(): void
    {
        $this->get('/demo/minimalist-white')->assertRedirect('/demo/elegant-minimalist');
    }

    public function test_invitation_renders_wishes_and_accepts_rsvp_with_phone(): void
    {
        $role = Role::firstOrCreate(['name' => 'customer']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $theme = InvitationTheme::create([
            'name' => 'Elegant Minimalist',
            'slug' => 'elegant-minimalist',
            'category' => 'elegant',
            'template_file' => 'elegant-minimalist',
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
            ->assertSee('bca.png', false)
            ->assertSee('name="phone"', false);

        $this->post(route('invitation.rsvp', $invitation->invitation_code), [
            'name' => 'Tamu Test',
            'phone' => '081234567890',
            'rsvp_status' => 'attending',
            'message' => 'Selamat ya!',
        ])->assertRedirect(route('invitation.show', $invitation->invitation_code));

        $this->assertDatabaseHas('guests', [
            'invitation_id' => $invitation->id,
            'name' => 'Tamu Test',
            'phone' => '081234567890',
            'rsvp_status' => 'attending',
        ]);
    }
}
