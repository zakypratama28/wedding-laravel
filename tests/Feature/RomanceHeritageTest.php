<?php

namespace Tests\Feature;

use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RomanceHeritageTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_renders_romance_heritage_sections_and_rsvp_fields(): void
    {
        $this->get(route('invitation.demo', 'romance-heritage'))
            ->assertOk()
            ->assertSee('Romance Heritage')
            ->assertSee('BATAK-ICON.webp', false)
            ->assertSee('id="couple"', false)
            ->assertSee('id="date"', false)
            ->assertSee('id="gallery"', false)
            ->assertSee('id="gift"', false)
            ->assertSee('id="rsvp"', false)
            ->assertSee('name="rsvp_status"', false)
            ->assertSee('name="attending_count"', false)
            ->assertDontSee('name="attendance"', false)
            ->assertDontSee('INVMOMENT', false)
            ->assertSee('id="song"', false)
            ->assertSee('A-Thousand-Years-The-Piano-Guys.m4a', false)
            ->assertSee('invitation-quick-nav', false);
    }

    public function test_old_floral_romance_demo_redirects_to_romance_heritage(): void
    {
        $this->get('/demo/floral-romance')->assertRedirect('/demo/romance-heritage');
    }

    public function test_invitation_renders_wishes_banks_and_accepts_rsvp(): void
    {
        $role = Role::firstOrCreate(['name' => 'customer']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $theme = InvitationTheme::create([
            'name' => 'Romance Heritage',
            'slug' => 'romance-heritage',
            'category' => 'traditional',
            'template_file' => 'romance-heritage',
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
            'bank_name_2' => 'BRI',
            'bank_account_number_2' => '9876543210',
            'bank_account_name_2' => 'Raka Pratama',
            'custom_music' => 'invitations/music/test.mp3',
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
            ->assertSee('9876543210')
            ->assertSee('bca.webp', false)
            ->assertSee('bri.webp', false)
            ->assertSee('id="song"', false)
            ->assertSee('test.mp3');

        $this->post(route('invitation.rsvp', $invitation->invitation_code), [
            'name' => 'Tamu Test',
            'rsvp_status' => 'attending',
            'attending_count' => 2,
            'message' => 'Selamat ya!',
        ])->assertRedirect(route('invitation.show', $invitation->invitation_code));

        $this->assertDatabaseHas('guests', [
            'invitation_id' => $invitation->id,
            'name' => 'Tamu Test',
            'rsvp_status' => 'attending',
            'attending_count' => 2,
        ]);

        $this->assertDatabaseHas('guest_wishes', [
            'invitation_id' => $invitation->id,
            'guest_name' => 'Tamu Test',
            'message' => 'Selamat ya!',
        ]);
    }
}
