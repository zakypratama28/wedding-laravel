<?php

namespace Tests\Feature;

use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IvoryEleganceTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        $role = Role::firstOrCreate(['name' => 'customer']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_demo_uses_islamic_content_without_a_gallery(): void
    {
        $this->get(route('invitation.demo', 'rustic-garden'))
            ->assertOk()
            ->assertSee('QS. Ar-Rum: 21')
            ->assertSee('Akad Nikah')
            ->assertSee('Walimatul')
            ->assertSee('Christina-Perri-A-Thousand-Years-The-Piano-Guys.m4a')
            ->assertSee('data-reveal', false)
            ->assertSee('data-words', false)
            ->assertSee('corner-floral', false)
            ->assertSee('spin-ornament', false)
            ->assertSee('scroll-cue', false)
            ->assertDontSee('Galeri Foto');
    }

    public function test_second_bank_account_is_saved(): void
    {
        $this->actingAs($this->customer())->post(route('dashboard.invitations.store'), [
            'bride_name' => 'Ayu',
            'groom_name' => 'Budi',
            'bride_instagram' => '@ayu',
            'groom_instagram' => 'budi',
            'opening_quote' => 'Kutipan pembuka khusus.',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Ayu',
            'bank_name_2' => 'BSI',
            'bank_account_number_2' => '9876543210',
            'bank_account_name_2' => 'Budi',
        ])->assertRedirect();

        $this->assertDatabaseHas('wedding_invitations', [
            'bride_name' => 'Ayu',
            'bride_instagram' => '@ayu',
            'groom_instagram' => 'budi',
            'opening_quote' => 'Kutipan pembuka khusus.',
            'bank_name_2' => 'BSI',
            'bank_account_number_2' => '9876543210',
            'bank_account_name_2' => 'Budi',
        ]);
    }

    public function test_custom_quote_and_instagram_render_without_story(): void
    {
        $customer = $this->customer();

        $theme = InvitationTheme::create([
            'name' => 'Ivory Elegance',
            'slug' => 'rustic-garden',
            'category' => 'islamic',
            'template_file' => 'rustic-garden',
            'is_active' => true,
        ]);

        $invitation = WeddingInvitation::create([
            'user_id' => $customer->id,
            'theme_id' => $theme->id,
            'bride_name' => 'Ayu',
            'groom_name' => 'Budi',
            'bride_instagram' => '@ayuu',
            'groom_instagram' => 'https://instagram.com/budii',
            'opening_quote' => 'Kutipan pembuka khusus.',
            'love_story' => 'Cerita yang tidak boleh tampil.',
            'status' => 'published',
        ]);

        $this->get(route('invitation.show', $invitation->invitation_code))
            ->assertOk()
            ->assertSee('Kutipan pembuka khusus.')
            ->assertSee('https://instagram.com/ayuu', false)
            ->assertSee('https://instagram.com/budii', false)
            ->assertDontSee('Our Story')
            ->assertDontSee('Cerita yang tidak boleh tampil.');
    }
}
