<?php

namespace Tests\Feature;

use App\Models\AqiqahInvitation;
use App\Models\Guest;
use App\Models\GuestWish;
use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AqiqahInvitationTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        $role = Role::firstOrCreate(['name' => 'customer']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function aqiqahTheme(): InvitationTheme
    {
        return InvitationTheme::where('event_type', 'aqiqah')->firstOrFail();
    }

    public function test_aqiqah_landing_and_catalog_render(): void
    {
        $this->get(route('aqiqah.landing'))
            ->assertOk()
            ->assertSee('Undangan Aqiqah Digital')
            ->assertSee('Taman Surga')
            ->assertSee('Batik Cilik');

        $this->get(route('aqiqah.templates'))
            ->assertOk()
            ->assertSee('Template Undangan Aqiqah')
            ->assertSee('Awan Manis')
            ->assertSee('Kayu Manis')
            ->assertSee('Pinisi Cilik')
            ->assertSee('Kebun Ceria')
            ->assertDontSee('Elegant Gold');
    }

    public function test_wedding_catalog_does_not_show_aqiqah_themes(): void
    {
        $this->get(route('templates'))
            ->assertOk()
            ->assertSee('Desain Template Undangan Digital')
            ->assertDontSee('Taman Surga');
    }

    public function test_all_aqiqah_demo_templates_render_with_motion(): void
    {
        $templates = InvitationTheme::availableTemplates('aqiqah');

        $this->assertCount(7, $templates);

        foreach ($templates as $template) {
            $this->get(route('aqiqah.demo', $template))
                ->assertOk()
                ->assertSee('Muhammad Rayyan')
                ->assertSee('Tasyakuran Aqiqah')
                ->assertSee('aqiqah-quick-nav', false)
                ->assertSee('motion-reveal', false)
                ->assertSee('id="rsvp"', false)
                ->assertSee('name="rsvp_status"', false);
        }
    }

    public function test_customer_can_create_publish_aqiqah_invitation(): void
    {
        $customer = $this->customer();
        $theme = $this->aqiqahTheme();

        $this->actingAs($customer)->post(route('dashboard.aqiqah.store'), [
            'baby_name' => 'Aisyah Zahra',
            'baby_nickname' => 'Aisyah',
            'baby_gender' => 'P',
            'child_order' => 2,
            'baby_birth_date' => '2026-12-01',
            'baby_birth_place' => 'Bandung',
            'father_name' => 'Budi Santoso',
            'mother_name' => 'Rina Kartika',
            'event_title' => 'Tasmiyah',
            'event_date' => '2026-12-24',
            'event_time' => '10:00',
            'venue_name' => 'Masjid Al-Falah',
            'venue_address' => 'Jl. Contoh No. 123, Bandung',
            'venue_map_link' => 'https://maps.google.com/?q=Monas',
            'name_meaning' => 'Aisyah berarti hidup.',
            'parents_message' => 'Semoga tumbuh salehah.',
            'event_notes' => "09.00 — Pembagian daging\n10.00 — Doa bersama",
            'theme_id' => $theme->id,
            'bank_name' => 'BSI',
            'bank_account_number' => '9876543210',
            'bank_account_name' => 'Rina Kartika',
        ])->assertRedirect();

        $this->assertDatabaseHas('aqiqah_invitations', [
            'user_id' => $customer->id,
            'baby_name' => 'Aisyah Zahra',
            'event_title' => 'Tasmiyah',
            'theme_id' => $theme->id,
            'status' => 'draft',
        ]);

        $invitation = AqiqahInvitation::firstOrFail();
        $this->assertStringStartsWith('AQ', $invitation->invitation_code);

        $this->actingAs($customer)
            ->get(route('dashboard.aqiqah.edit', $invitation))
            ->assertOk()
            ->assertSee('Tasmiyah')
            ->assertSee('Aisyah Zahra');

        $this->actingAs($customer)->put(route('dashboard.aqiqah.update', $invitation), [
            'baby_name' => 'Aisyah Zahra',
            'event_title' => 'Tasmiyah',
            'event_date' => '2026-12-24',
            'theme_id' => $theme->id,
            'status' => 'published',
        ])->assertRedirect();

        $this->assertSame('published', $invitation->fresh()->status);

        $this->get(route('aqiqah.show', $invitation->invitation_code))
            ->assertOk()
            ->assertSee('Aisyah Zahra')
            ->assertSee('Tasmiyah');
    }

    public function test_public_rsvp_and_wish_are_stored_polymorphically(): void
    {
        $customer = $this->customer();
        $theme = $this->aqiqahTheme();
        $invitation = AqiqahInvitation::create([
            'user_id' => $customer->id,
            'theme_id' => $theme->id,
            'baby_name' => 'Rayyan',
            'event_date' => now()->addWeek(),
            'status' => 'published',
        ]);

        $this->post(route('aqiqah.rsvp', $invitation->invitation_code), [
            'name' => 'Tamu Aqiqah',
            'phone' => '08123456789',
            'rsvp_status' => 'attending',
            'attending_count' => 2,
            'message' => 'Barakallahu lakum.',
        ])->assertRedirect(route('aqiqah.show', $invitation->invitation_code));

        $this->assertDatabaseHas('guests', [
            'name' => 'Tamu Aqiqah',
            'invitable_type' => AqiqahInvitation::class,
            'invitable_id' => $invitation->id,
            'invitation_id' => null,
            'rsvp_status' => 'attending',
        ]);

        $this->assertDatabaseHas('guest_wishes', [
            'guest_name' => 'Tamu Aqiqah',
            'invitable_type' => AqiqahInvitation::class,
            'invitable_id' => $invitation->id,
            'invitation_id' => null,
        ]);
    }

    public function test_aqiqah_guest_management_is_owner_only_and_rsvp_tracker_has_tabs(): void
    {
        $owner = $this->customer();
        $other = $this->customer();
        $theme = $this->aqiqahTheme();

        $invitation = AqiqahInvitation::create([
            'user_id' => $owner->id,
            'theme_id' => $theme->id,
            'baby_name' => 'Rayyan',
            'status' => 'published',
        ]);

        $this->actingAs($owner)->post(route('dashboard.aqiqah.guests.store', $invitation), [
            'name' => 'Tamu Undangan',
            'phone' => '0899999999',
        ])->assertRedirect(route('dashboard.aqiqah.guests.index', $invitation));

        $guest = Guest::firstOrFail();
        $this->assertSame($invitation->id, $guest->invitable_id);
        $this->assertSame(AqiqahInvitation::class, $guest->invitable_type);

        $this->actingAs($owner)
            ->get(route('dashboard.aqiqah.guests.index', $invitation))
            ->assertOk()
            ->assertSee('Tamu Undangan');

        $this->actingAs($other)
            ->get(route('dashboard.aqiqah.guests.index', $invitation))
            ->assertForbidden();

        $this->actingAs($owner)
            ->get(route('dashboard.rsvp.index', ['type' => 'aqiqah']))
            ->assertOk()
            ->assertSee('Tamu Undangan')
            ->assertSee('Aqiqah');

        $this->assertSame(1, Guest::where('invitable_type', AqiqahInvitation::class)->count());
        $this->assertSame(0, GuestWish::count());
    }

    public function test_homepage_shows_template_thumbnails_and_two_template_buttons(): void
    {
        $theme = InvitationTheme::create([
            'name' => 'Contoh Tema',
            'slug' => 'contoh-tema',
            'category' => 'elegant',
            'event_type' => 'wedding',
            'template_file' => 'elegant-gold',
            'thumbnail' => 'themes/elegant-gold.jpg',
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Lihat Template Wedding Invitation')
            ->assertSee('Lihat Template Aqiqah Invitation')
            ->assertSee('assets/img/logo-weddintation.svg', false)
            ->assertSee('assets/img/themes/elegant-gold.jpg', false)
            ->assertSee('Undangan Aqiqah Digital')
            ->assertSee('Template Aktif')
            ->assertSee('Modul Undangan')
            ->assertSee('Rp 80K')
            ->assertSee('Rp 110K')
            ->assertSee('Rp 135K')
            ->assertSee('Terlaris')
            ->assertSee('089513754549')
            ->assertDontSee('Modul Baru')
            ->assertDontSee('#1 di Indonesia')
            ->assertDontSee('50K+')
            ->assertDontSee('1M+')
            ->assertDontSee('100+')
            ->assertDontSee('Rp 199K')
            ->assertDontSee('Rp 499K')
            ->assertDontSee('WhatsApp Blast')
            ->assertDontSee('API Access');
    }

    public function test_logo_and_auth_pages_use_new_brand_mark(): void
    {
        $this->assertFileExists(public_path('assets/img/logo-weddintation.svg'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('assets/img/logo-weddintation.svg', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('assets/img/logo-weddintation.svg', false);
    }

    public function test_theme_choice_redirects_to_aqiqah_editor_after_login(): void
    {
        $customer = $this->customer();
        $theme = $this->aqiqahTheme();

        $this->get(route('login', ['theme_id' => $theme->id]))->assertOk();

        $this->post(route('login'), [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard.aqiqah.create', ['theme_id' => $theme->id]));
    }
}
