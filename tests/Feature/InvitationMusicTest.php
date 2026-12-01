<?php

namespace Tests\Feature;

use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvitationMusicTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        $role = Role::firstOrCreate(['name' => 'customer']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_music_file_can_be_uploaded_and_removed(): void
    {
        Storage::fake('public');

        $customer = $this->customer();
        $file = UploadedFile::fake()->create('lagu-pernikahan.mp3', 1024, 'audio/mpeg');

        $this->actingAs($customer)->post(route('dashboard.invitations.store'), [
            'bride_name' => 'Ayu',
            'groom_name' => 'Budi',
            'music_file' => $file,
        ])->assertRedirect();

        $invitation = WeddingInvitation::firstOrFail();
        $musicPath = $invitation->custom_music;

        $this->assertStringStartsWith('invitations/music/', $musicPath);
        Storage::disk('public')->assertExists($musicPath);

        $this->actingAs($customer)->put(route('dashboard.invitations.update', $invitation), [
            'bride_name' => 'Ayu',
            'groom_name' => 'Budi',
            'custom_music' => $musicPath,
            'remove_music' => 1,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertNull($invitation->fresh()->custom_music);
        Storage::disk('public')->assertMissing($musicPath);
    }

    public function test_countdown_uses_a_valid_iso_datetime(): void
    {
        $customer = $this->customer();

        $theme = InvitationTheme::create([
            'name' => 'Maroon 3D',
            'slug' => 'maroon-3d',
            'category' => 'elegant',
            'template_file' => 'maroon-3d',
            'is_active' => true,
        ]);

        $invitation = WeddingInvitation::create([
            'user_id' => $customer->id,
            'theme_id' => $theme->id,
            'bride_name' => 'Ayu',
            'groom_name' => 'Budi',
            'status' => 'published',
            'wedding_date' => '2026-12-31',
            'wedding_time' => '11:00:00',
        ]);

        $this->get(route('invitation.show', $invitation->invitation_code))
            ->assertOk()
            ->assertSee('2026-12-31T11:00:00', false)
            ->assertDontSee('T11:00:00:00', false);
    }
}
