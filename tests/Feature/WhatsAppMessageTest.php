<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_message_is_personalized_and_uses_the_invitation_link(): void
    {
        $role = Role::firstOrCreate(['name' => 'customer']);
        $customer = User::factory()->create(['role_id' => $role->id]);

        $invitation = WeddingInvitation::create([
            'user_id' => $customer->id,
            'bride_name' => 'Marhaeny',
            'groom_name' => 'Anton',
            'wedding_date' => '2026-12-05',
        ]);

        $link = route('invitation.show', $invitation->invitation_code);
        $message = $invitation->whatsappMessage('Zaky & Partner');

        $this->assertStringContainsString("Kepada Yth.\nBapak/Ibu/Saudara/i\n*Zaky & Partner*", $message);
        $this->assertStringContainsString($link.'?to=Zaky%20%26%20Partner', $message);
        $this->assertStringContainsString('*Marhaeny & Anton*', $message);
        $this->assertStringContainsString('Silakan konfirmasi kehadiran', $message);
        $this->assertStringContainsString('_Undangan digital by Weddintation_', $message);

        $general = $invitation->whatsappMessage();

        $this->assertStringNotContainsString('?to=', $general);
        $this->assertStringContainsString($link, $general);
        $this->assertStringContainsString("Kepada Yth.\nBapak/Ibu/Saudara/i\n_______", $general);
    }
}
