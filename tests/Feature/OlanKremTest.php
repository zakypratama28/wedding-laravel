<?php

namespace Tests\Feature;

use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OlanKremTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_renders_olan_krem_cover_and_sections(): void
    {
        $this->get(route('invitation.demo', 'olan-krem'))
            ->assertOk()
            ->assertSee('Olan Krem')
            ->assertSee('id="hero"', false)
            ->assertSee('id="couple"', false)
            ->assertSee('id="gallery"', false)
            ->assertSee('id="countdown"', false)
            ->assertSee('id="events"', false)
            ->assertSee('id="story"', false)
            ->assertSee('id="gift"', false)
            ->assertSee('id="rsvp"', false)
            ->assertSee('name="rsvp_status"', false)
            ->assertSee('Kepada Yth.')
            ->assertSee('Tamu Undangan')
            ->assertSee('assets/themes/olan-krem/css/theme.css', false)
            ->assertSee('A-Thousand-Years-The-Piano-Guys.m4a', false)
            ->assertDontSee('katsudoto.id', false);
    }

    public function test_demo_shows_guest_name_from_query(): void
    {
        $this->get(route('invitation.demo', ['template' => 'olan-krem', 'to' => 'Zaky & Partner']))
            ->assertOk()
            ->assertSee('Kepada Yth.')
            ->assertSee('Zaky')
            ->assertSee('Partner');
    }

    public function test_old_sage_green_demo_redirects_to_olan_krem(): void
    {
        $this->get('/demo/sage-green')->assertRedirect('/demo/olan-krem');
    }

    public function test_invitation_renders_wishes_and_accepts_rsvp(): void
    {
        $role = Role::firstOrCreate(['name' => 'customer']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $theme = InvitationTheme::create([
            'name' => 'Olan Krem',
            'slug' => 'olan-krem',
            'category' => 'elegant',
            'template_file' => 'olan-krem',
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

        $this->get(route('invitation.show', $invitation->invitation_code).'?to=Zaky%20%26%20Partner')
            ->assertOk()
            ->assertSee('Kepada Yth.')
            ->assertSee('Zaky')
            ->assertSee('Selamat menempuh hidup baru.')
            ->assertSee('1234567890');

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
