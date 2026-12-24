<?php

namespace Tests\Feature;

use App\Models\GameGuestToken;
use App\Models\GamePrize;
use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use App\Services\WeddingGameData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PixelGameTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        $role = Role::firstOrCreate(['name' => 'customer']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function admin(): User
    {
        $role = Role::firstOrCreate(['name' => 'admin']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function pxTheme(): InvitationTheme
    {
        return InvitationTheme::where('slug', 'pixel-love-story')->firstOrFail();
    }

    private function publishedInvitation(): WeddingInvitation
    {
        $customer = $this->customer();

        return WeddingInvitation::create([
            'user_id' => $customer->id,
            'theme_id' => $this->pxTheme()->id,
            'bride_name' => 'Elsa',
            'groom_name' => 'Dimas',
            'bride_father' => 'Bapak Ahmad',
            'bride_mother' => 'Ibu Siti',
            'groom_father' => 'Bapak Budi',
            'groom_mother' => 'Ibu Rina',
            'wedding_date' => '2027-01-10',
            'wedding_time' => '11:00',
            'akad_date' => '2027-01-10',
            'akad_time' => '09:00',
            'venue_name' => 'Masjid Agung',
            'venue_address' => 'Jl. Contoh No. 1',
            'venue_map_link' => 'https://maps.google.com/?q=Monas',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Elsa',
            'status' => 'published',
        ]);
    }

    public function test_demo_renders_dimas_and_elsa_game_shell(): void
    {
        $this->get(route('invitation.demo', 'pixel-love-story'))
            ->assertOk()
            ->assertSee('Pixel Love Story')
            ->assertSee('Dimas')
            ->assertSee('Elsa')
            ->assertSee('loadingScreen', false)
            ->assertSee('charSelect', false)
            ->assertSee('gameRoot', false)
            ->assertSee('__PIXEL_GAME__', false)
            ->assertSee('Pilih Karaktermu')
            ->assertSee('Lihat Undangan Langsung');
    }

    public function test_live_game_uses_invitation_data_and_renders_shell(): void
    {
        $invitation = $this->publishedInvitation();

        $this->get(route('invitation.show', $invitation->invitation_code))
            ->assertOk()
            ->assertSee('Pixel Love Story')
            ->assertSee('Dimas')
            ->assertSee('Elsa')
            ->assertSee('Masjid Agung')
            ->assertSee('Jl. Contoh No. 1')
            ->assertSee('Lihat Undangan Langsung')
            ->assertSee('charSelect', false);
    }

    public function test_config_defaults_are_editable_and_contain_placeholders(): void
    {
        $this->assertFileExists(config_path('wedding.json'));

        $config = WeddingGameData::config();

        $this->assertSame('Dimas', $config['couple']['groom_name']);
        $this->assertSame('Elsa', $config['couple']['bride_name']);
        $this->assertStringContainsString('[Nama Tamu]', $config['greeting_template']);
        $this->assertNotEmpty($config['merchandise']);
        $this->assertStringContainsString('[ISI]', $config['events']['venue_name']);
    }

    public function test_state_validates_token_and_returns_prizes(): void
    {
        $invitation = $this->publishedInvitation();
        GamePrize::create(['invitation_id' => $invitation->id, 'name' => 'Tumbler', 'stock' => 2, 'weight' => 1]);
        GameGuestToken::create(['invitation_id' => $invitation->id, 'guest_name' => 'Budi', 'token' => 'token-budi']);

        $this->getJson(route('game.state', ['code' => $invitation->invitation_code, 'token' => 'token-budi']))
            ->assertOk()
            ->assertJsonPath('token_valid', true)
            ->assertJsonPath('guest_name', 'Budi')
            ->assertJsonPath('already_spun', false)
            ->assertJsonPath('can_spin', true)
            ->assertJsonCount(1, 'prizes');

        $this->getJson(route('game.state', ['code' => $invitation->invitation_code, 'token' => 'token-salah']))
            ->assertOk()
            ->assertJsonPath('token_valid', false)
            ->assertJsonPath('can_spin', false);
    }

    public function test_spin_is_server_decided_and_only_once_per_token(): void
    {
        $invitation = $this->publishedInvitation();
        $prize = GamePrize::create(['invitation_id' => $invitation->id, 'name' => 'Tumbler', 'stock' => 2, 'weight' => 1]);
        $token = GameGuestToken::create(['invitation_id' => $invitation->id, 'guest_name' => 'Budi', 'token' => 'token-budi']);

        $response = $this->postJson(route('game.spin', $invitation->invitation_code), ['token' => 'token-budi'])
            ->assertOk()
            ->assertJsonPath('status', 'won')
            ->assertJsonPath('prize.name', 'Tumbler')
            ->assertJsonPath('claimed', false);

        $claimCode = $response->json('claim_code');
        $this->assertNotEmpty($claimCode);

        $token->refresh();
        $this->assertNotNull($token->spun_at);
        $this->assertSame($prize->id, $token->prize_id);
        $this->assertSame($claimCode, $token->claim_code);
        $this->assertSame(1, $prize->fresh()->stock);

        $second = $this->postJson(route('game.spin', $invitation->invitation_code), ['token' => 'token-budi'])
            ->assertOk()
            ->assertJsonPath('status', 'already_spun')
            ->assertJsonPath('claim_code', $claimCode);

        $this->assertSame($prize->id, $second->json('prize.id'));
        $this->assertSame(1, $prize->fresh()->stock);

        $this->getJson(route('game.state', ['code' => $invitation->invitation_code, 'token' => 'token-budi']))
            ->assertOk()
            ->assertJsonPath('already_spun', true)
            ->assertJsonPath('claim_code', $claimCode)
            ->assertJsonPath('can_spin', false);
    }

    public function test_out_of_stock_prize_is_never_awarded_and_token_stays_unused(): void
    {
        $invitation = $this->publishedInvitation();
        $empty = GamePrize::create(['invitation_id' => $invitation->id, 'name' => 'Habis', 'stock' => 0, 'weight' => 99]);
        $available = GamePrize::create(['invitation_id' => $invitation->id, 'name' => 'Tersedia', 'stock' => 1, 'weight' => 1]);
        $first = GameGuestToken::create(['invitation_id' => $invitation->id, 'guest_name' => 'A', 'token' => 'token-a']);

        $this->postJson(route('game.spin', $invitation->invitation_code), ['token' => 'token-a'])
            ->assertOk()
            ->assertJsonPath('status', 'won')
            ->assertJsonPath('prize.id', $available->id);

        $this->assertSame(0, $available->fresh()->stock);
        $this->assertSame(0, $empty->fresh()->stock);

        $second = GameGuestToken::create(['invitation_id' => $invitation->id, 'guest_name' => 'B', 'token' => 'token-b']);
        $this->postJson(route('game.spin', $invitation->invitation_code), ['token' => 'token-b'])
            ->assertOk()
            ->assertJsonPath('status', 'no_stock');

        $this->assertNull($second->fresh()->spun_at);
        $this->assertNull($second->fresh()->prize_id);

        $this->postJson(route('game.spin', $invitation->invitation_code), ['token' => 'tidak-ada'])
            ->assertStatus(422);
    }

    public function test_admin_can_manage_prizes_tokens_and_claim(): void
    {
        $admin = $this->admin();
        $invitation = $this->publishedInvitation();

        $this->actingAs($admin)
            ->get(route('admin.game.index', ['invitation_id' => $invitation->id]))
            ->assertOk()
            ->assertSee('Game Pixel')
            ->assertSee('Merchandise')
            ->assertSee('#'.$invitation->invitation_code);

        $this->actingAs($admin)->post(route('admin.game.prizes.store'), [
            'invitation_id' => $invitation->id,
            'name' => 'Mug Edisi Khusus',
            'description' => 'Mug keramik',
            'stock' => 7,
            'weight' => 2,
        ])->assertRedirect();

        $prize = GamePrize::where('name', 'Mug Edisi Khusus')->firstOrFail();
        $this->assertSame(7, $prize->stock);

        $this->actingAs($admin)->put(route('admin.game.prizes.update', $prize), [
            'name' => 'Mug Edisi Khusus',
            'description' => 'Mug keramik',
            'stock' => 4,
            'weight' => 2,
            'is_active' => 1,
        ])->assertRedirect();
        $this->assertSame(4, $prize->fresh()->stock);

        $this->actingAs($admin)->post(route('admin.game.tokens.store'), [
            'invitation_id' => $invitation->id,
            'guest_name' => 'Tamu Undangan',
            'amount' => 2,
        ])->assertRedirect();

        $this->assertSame(2, GameGuestToken::where('invitation_id', $invitation->id)->count());

        $token = GameGuestToken::firstOrFail();
        $token->update(['spun_at' => now(), 'prize_id' => $prize->id, 'claim_code' => 'GIFT-TEST1234']);

        $this->actingAs($admin)->post(route('admin.game.tokens.claim', $token))->assertRedirect();
        $this->assertNotNull($token->fresh()->claimed_at);

        $this->actingAs($admin)->post(route('admin.game.tokens.claim', $token))->assertRedirect();
        $this->assertNull($token->fresh()->claimed_at);
    }

    public function test_non_admin_cannot_access_game_admin(): void
    {
        $customer = $this->customer();

        $this->actingAs($customer)
            ->get(route('admin.game.index'))
            ->assertForbidden();
    }
}
