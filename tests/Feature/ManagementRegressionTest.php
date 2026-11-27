<?php

namespace Tests\Feature;

use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ManagementRegressionTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        $role = Role::firstOrCreate(['name' => 'customer']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function invitation(User $owner): WeddingInvitation
    {
        return WeddingInvitation::create([
            'user_id' => $owner->id,
            'bride_name' => 'Bride',
            'groom_name' => 'Groom',
        ]);
    }

    public function test_admin_can_update_role_status_and_password(): void
    {
        $adminRole = Role::create(['name' => 'admin']);
        $customer = $this->customer();
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $customer))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.users.update', $customer), [
                'name' => 'Nama Baru',
                'email' => $customer->email,
                'phone' => '081234567890',
                'role_id' => $customer->role_id,
                'is_active' => 0,
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect(route('admin.users.index'));

        $customer->refresh();

        $this->assertSame('Nama Baru', $customer->name);
        $this->assertFalse($customer->is_active);
        $this->assertTrue(Hash::check('password-baru', $customer->password));
    }

    public function test_admin_theme_pages_render(): void
    {
        $adminRole = Role::create(['name' => 'admin']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $theme = InvitationTheme::create([
            'name' => 'Tema Uji',
            'slug' => 'tema-uji',
            'category' => 'elegant',
        ]);

        $this->actingAs($admin)->get(route('admin.themes.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.themes.edit', $theme))->assertOk();
    }

    public function test_ai_playground_is_disabled(): void
    {
        $adminRole = Role::create(['name' => 'admin']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        config(['ai.enabled' => false]);

        $this->actingAs($admin)
            ->get(route('admin.ai.playground'))
            ->assertNotFound();
    }

    public function test_theme_template_mapping_is_used(): void
    {
        $owner = $this->customer();
        $theme = InvitationTheme::create([
            'name' => 'Tema Rustic',
            'slug' => 'tema-rustic',
            'category' => 'rustic',
            'template_file' => 'rustic-garden',
        ]);

        $invitation = WeddingInvitation::create([
            'user_id' => $owner->id,
            'theme_id' => $theme->id,
            'bride_name' => 'Bride',
            'groom_name' => 'Groom',
            'wedding_date' => now()->addMonth(),
            'wedding_time' => '10:00',
            'venue_name' => 'Venue',
            'venue_address' => 'Alamat',
            'status' => 'published',
        ]);

        $this->get(route('invitation.show', $invitation->invitation_code))
            ->assertOk()
            ->assertViewIs('invitation-templates.rustic-garden');
    }

    public function test_guest_attending_count_is_updated(): void
    {
        $owner = $this->customer();
        $invitation = $this->invitation($owner);
        $guest = $invitation->guests()->create(['name' => 'Tamu', 'attending_count' => 1]);

        $this->actingAs($owner)
            ->put(route('dashboard.guests.update', [$invitation, $guest]), [
                'name' => 'Tamu',
                'attending_count' => 4,
            ])
            ->assertRedirect(route('dashboard.guests.index', $invitation));

        $this->assertDatabaseHas('guests', [
            'id' => $guest->id,
            'attending_count' => 4,
        ]);
    }
}
