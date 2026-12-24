<?php

namespace Tests\Feature;

use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesaBahagiaTest extends TestCase
{
    use RefreshDatabase;

    private function publishedInvitation(): WeddingInvitation
    {
        $role = Role::firstOrCreate(['name' => 'customer']);
        $user = User::factory()->create(['role_id' => $role->id]);
        $theme = InvitationTheme::where('slug', 'desa-bahagia')->firstOrFail();

        return WeddingInvitation::create([
            'user_id' => $user->id,
            'theme_id' => $theme->id,
            'groom_name' => 'Bagas Saputra',
            'bride_name' => 'Nadia Putri',
            'groom_father' => 'Bapak Hartono',
            'groom_mother' => 'Ibu Dewi',
            'bride_father' => 'Bapak Sutrisno',
            'bride_mother' => 'Ibu Ratna',
            'akad_date' => '2027-03-20',
            'akad_time' => '08:00',
            'wedding_date' => '2027-03-20',
            'wedding_time' => '11:00',
            'venue_name' => 'Gedung Serbaguna Melati',
            'venue_address' => 'Jl. Mawar No. 7, Bandung',
            'venue_map_link' => 'https://maps.google.com/?q=Bandung',
            'bank_name' => 'BRI',
            'bank_account_number' => '0099887766',
            'bank_account_name' => 'Bagas Saputra',
            'love_story' => 'Kami bertemu di kampus dan tumbuh bersama.',
            'gallery_photos' => [],
            'status' => 'published',
        ]);
    }

    public function test_desa_bahagia_theme_is_registered(): void
    {
        $theme = InvitationTheme::where('slug', 'desa-bahagia')->first();

        $this->assertNotNull($theme);
        $this->assertSame('Desa Bahagia', $theme->name);
        $this->assertSame('desa-bahagia', $theme->template_file);
        $this->assertSame('rustic', $theme->category);
        $this->assertSame('themes/desa-bahagia.jpg', $theme->thumbnail);
        $this->assertTrue($theme->is_active);
    }

    public function test_all_theme_assets_exist(): void
    {
        $base = public_path('assets/themes/desa-bahagia');
        foreach ([
            'css/tailwind.css', 'css/global.css', 'css/village.css', 'js/game.js',
            'img/map.png', 'img/guest_1.png', 'img/guest_8.png', 'img/groom_1.png', 'img/bride_1.png',
            'img/chicken.png', 'img/duck.png', 'img/butterfly.png', 'img/koi.png', 'img/koi2.png',
            'fonts/c565b14407d34fed-s.p.woff2', 'fonts/aaf0e744731a46d3-s.woff2',
        ] as $file) {
            $this->assertFileExists($base.'/'.$file, $file);
        }
        $this->assertFileExists(public_path('assets/img/themes/desa-bahagia.jpg'));
        $this->assertCount(61, glob($base.'/img/*.png'));
        $this->assertCount(16, glob($base.'/fonts/*.woff2'));
        $villageCss = file_get_contents($base.'/css/village.css');
        $this->assertStringNotContainsString('/customer-satulove', $villageCss);
        $this->assertStringContainsString('game-village_stage__jVdzb', $villageCss);
    }

    public function test_demo_renders_desa_bahagia_shell(): void
    {
        $response = $this->get(route('invitation.demo', 'desa-bahagia'));
        $response->assertOk()
            ->assertSee('Desa Bahagia')
            ->assertSee('Dimas')
            ->assertSee('Rani')
            ->assertSee('07 . 02 . 27')
            ->assertSee('__DESA_BAHAGIA__', false)
            ->assertSee('game-village_backdrop__I0Fp0', false)
            ->assertSee('game-village_stage__jVdzb', false)
            ->assertSee('assets/themes/desa-bahagia/css/village.css', false)
            ->assertSee('assets/themes/desa-bahagia/js/game.js', false)
            ->assertSee('Gedung Serbaguna Desa Harmoni')
            ->assertSee('Christina-Perri-A-Thousand-Years')
            ->assertSee('"demo":true', false);
    }

    public function test_live_invitation_uses_own_data_and_rsvp_url(): void
    {
        $invitation = $this->publishedInvitation();
        $invitation->wishes()->create([
            'guest_name' => 'Sinta',
            'message' => 'Selamat menempuh hidup baru!',
            'is_approved' => true,
        ]);

        $this->get(route('invitation.show', ['code' => $invitation->invitation_code, 'to' => 'Rina']))
            ->assertOk()
            ->assertSee('Bagas')
            ->assertSee('Nadia')
            ->assertSee('Gedung Serbaguna Melati')
            ->assertSee('Jl. Mawar No. 7, Bandung')
            ->assertSee('Sabtu, 20 Maret 2027')
            ->assertSee('BRI')
            ->assertSee('0099887766')
            ->assertSee('Selamat menempuh hidup baru!')
            ->assertSee('Rina')
            ->assertSee('"demo":false', false)
            ->assertSee('\/v\/'.$invitation->invitation_code.'\/rsvp', false)
            ->assertDontSee('Gedung Serbaguna Desa Harmoni');
    }
}
