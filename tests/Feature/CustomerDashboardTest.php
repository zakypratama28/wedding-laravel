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

        $this->get(route('dashboard.invitations.edit', $invitation))
            ->assertOk()
            ->assertSee('Publikasi');
    }
}
