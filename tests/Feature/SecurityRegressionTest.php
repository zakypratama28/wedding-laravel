<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityRegressionTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        $role = Role::firstOrCreate(['name' => 'customer']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function invitation(User $owner, string $status = 'published'): WeddingInvitation
    {
        return WeddingInvitation::create([
            'user_id'    => $owner->id,
            'bride_name' => 'Bride',
            'groom_name' => 'Groom',
            'status'     => $status,
        ]);
    }

    public function test_guest_update_is_scoped_to_its_invitation(): void
    {
        $attacker = $this->customer();
        $victim   = $this->customer();

        $ownInvitation   = $this->invitation($attacker);
        $otherInvitation = $this->invitation($victim);
        $otherGuest      = $otherInvitation->guests()->create(['name' => 'Tamu Korban']);

        $this->actingAs($attacker)
            ->put(route('dashboard.guests.update', [$ownInvitation, $otherGuest]), [
                'name' => 'Diubah',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('guests', [
            'id'   => $otherGuest->id,
            'name' => 'Tamu Korban',
        ]);
    }

    public function test_draft_invitation_is_only_visible_to_owner(): void
    {
        $owner = $this->customer();
        $draft = $this->invitation($owner, 'draft');

        $this->get(route('invitation.show', $draft->invitation_code))
            ->assertNotFound();

        $this->actingAs($owner)
            ->get(route('invitation.show', $draft->invitation_code))
            ->assertOk();

        $draft->update(['status' => 'published']);
        auth()->logout();

        $this->get(route('invitation.show', $draft->invitation_code))
            ->assertOk();
    }

    public function test_login_is_throttled_after_five_attempts(): void
    {
        $credentials = ['email' => 'test@example.com', 'password' => 'salah'];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', $credentials)->assertStatus(302);
        }

        $this->post('/login', $credentials)->assertStatus(429);
    }

    public function test_rsvp_is_throttled_after_ten_attempts(): void
    {
        $invitation = $this->invitation($this->customer());
        $url        = route('invitation.rsvp', $invitation->invitation_code);

        for ($i = 0; $i < 10; $i++) {
            $this->post($url, [
                'name'        => 'Tamu '.$i,
                'phone'       => '0812000000'.$i,
                'rsvp_status' => 'attending',
            ])->assertStatus(302);
        }

        $this->post($url, [
            'name'        => 'Tamu Spam',
            'phone'       => '081299999999',
            'rsvp_status' => 'attending',
        ])->assertStatus(429);
    }
}
