<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        $role = Role::firstOrCreate(['name' => 'customer']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_dashboard_and_editor_render(): void
    {
        $customer = $this->customer();

        $this->actingAs($customer)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee('Persiapan Undangan');

        $this->get(route('dashboard.invitations.create'))
            ->assertOk()
            ->assertSee('Undangan Baru');

        $invitation = WeddingInvitation::create([
            'user_id' => $customer->id,
            'bride_name' => 'Ayu',
            'groom_name' => 'Budi',
            'status' => 'draft',
        ]);

        $this->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee('Daftar Tamu');

        $this->get(route('dashboard.invitations.edit', $invitation))
            ->assertOk()
            ->assertSee('Publikasi');
    }

    public function test_guest_can_be_added_with_name_and_phone_only(): void
    {
        $customer = $this->customer();

        $invitation = WeddingInvitation::create([
            'user_id' => $customer->id,
            'bride_name' => 'Ayu',
            'groom_name' => 'Budi',
            'status' => 'draft',
        ]);

        $this->actingAs($customer)->post(route('dashboard.guests.store', $invitation), [
            'name' => 'Zaky',
            'phone' => '08123456789',
        ])->assertRedirect();

        $this->assertDatabaseHas('guests', [
            'invitation_id' => $invitation->id,
            'name' => 'Zaky',
            'phone' => '08123456789',
            'attending_count' => 1,
        ]);

        $this->get(route('dashboard.guests.index', $invitation))
            ->assertOk()
            ->assertSee('Kirim WA');
    }
}
