<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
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
            ->assertDontSee('Galeri Foto');
    }

    public function test_second_bank_account_is_saved(): void
    {
        $this->actingAs($this->customer())->post(route('dashboard.invitations.store'), [
            'bride_name' => 'Ayu',
            'groom_name' => 'Budi',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Ayu',
            'bank_name_2' => 'BSI',
            'bank_account_number_2' => '9876543210',
            'bank_account_name_2' => 'Budi',
        ])->assertRedirect();

        $this->assertDatabaseHas('wedding_invitations', [
            'bride_name' => 'Ayu',
            'bank_name_2' => 'BSI',
            'bank_account_number_2' => '9876543210',
            'bank_account_name_2' => 'Budi',
        ]);
    }
}
