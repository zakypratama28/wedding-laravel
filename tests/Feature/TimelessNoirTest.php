<?php

namespace Tests\Feature;

use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimelessNoirTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_renders_timeless_noir_cover_and_sections(): void
    {
        $this->get(route('invitation.demo', 'timeless-noir'))
            ->assertOk()
            ->assertSee('Timeless Noir')
            ->assertSee('id="modalInvitation"', false)
            ->assertSee('background-1', false)
            ->assertSee('background-2', false)
            ->assertSee('id="quote"', false)
            ->assertSee('id="couple"', false)
            ->assertSee('id="events"', false)
            ->assertSee('id="story"', false)
            ->assertSee('id="gallery"', false)
            ->assertSee('id="gift"', false)
            ->assertSee('id="wish-section"', false)
            ->assertSee('id="closing"', false)
            ->assertDontSee('Instagram Stories')
            ->assertDontSee('Live Streaming')
            ->assertSee('dresscode-parking.png', false)
            ->assertSee('styles.css', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="attending_count"', false)
            ->assertSee('name="rsvp_status"', false)
            ->assertSee('A-Thousand-Years-The-Piano-Guys.m4a', false)
            ->assertSee('invitation-quick-nav', false)
            ->assertSee('motion-reveal', false);
    }

    public function test_old_navy_elegance_demo_redirects_to_timeless_noir(): void
    {
        $this->get('/demo/navy-elegance')->assertRedirect('/demo/timeless-noir');
    }

    public function test_invitation_renders_wishes_and_accepts_rsvp_with_phone(): void
    {
        $role = Role::firstOrCreate(['name' => 'customer']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $theme = InvitationTheme::create([
            'name' => 'Timeless Noir',
            'slug' => 'timeless-noir',
            'category' => 'elegant',
            'template_file' => 'timeless-noir',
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
            'bank_name' => 'NAB',
            'bank_account_number' => '11223344',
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
            ->assertSee('11223344')
            ->assertSee('nab.svg', false);

        $this->post(route('invitation.rsvp', $invitation->invitation_code), [
            'name' => 'Tamu Test',
            'phone' => '081234567890',
            'rsvp_status' => 'attending',
            'attending_count' => 2,
            'message' => 'Selamat ya!',
        ])->assertRedirect(route('invitation.show', $invitation->invitation_code));

        $this->assertDatabaseHas('guests', [
            'invitation_id' => $invitation->id,
            'name' => 'Tamu Test',
            'phone' => '081234567890',
            'rsvp_status' => 'attending',
            'attending_count' => 2,
        ]);
    }
}
