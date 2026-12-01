<?php

namespace Tests\Feature;

use App\Mail\VerificationCodeMail;
use App\Models\InvitationTheme;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'customer']);
        Role::firstOrCreate(['name' => 'admin']);
    }

    private function registerUser(array $overrides = []): User
    {
        $email = $overrides['email'] ?? 'calon@example.com';

        $this->post(route('register'), array_merge([
            'name' => 'Calon Pengantin',
            'email' => $email,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'phone' => '081234567890',
        ], $overrides))->assertRedirect(route('verification.notice'));

        return User::where('email', $email)->firstOrFail();
    }

    private function codeFromMail(): string
    {
        $code = null;

        Mail::assertSent(VerificationCodeMail::class, function (VerificationCodeMail $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        return $code;
    }

    public function test_registration_requires_email_verification(): void
    {
        Mail::fake();

        $user = $this->registerUser();

        $this->assertNull($user->email_verified_at);
        $this->assertNotNull($user->verification_code);
        $this->assertNotSame($this->codeFromMail(), $user->verification_code);

        $this->get(route('dashboard.index'))
            ->assertRedirect(route('verification.notice'));

        $this->post(route('verification.verify'), ['code' => $this->codeFromMail()])
            ->assertRedirect(route('dashboard.index'));

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_wrong_or_expired_code_is_rejected(): void
    {
        Mail::fake();

        $user = $this->registerUser();
        $code = $this->codeFromMail();
        $wrong = $code === '111111' ? '222222' : '111111';

        $this->post(route('verification.verify'), ['code' => $wrong])
            ->assertSessionHasErrors('code');

        $this->assertSame(1, $user->fresh()->verification_attempts);
        $this->assertNull($user->fresh()->email_verified_at);

        $user->forceFill(['verification_expires_at' => now()->subMinute()])->save();
        $this->app['auth']->forgetGuards();

        $this->post(route('verification.verify'), ['code' => $code])
            ->assertSessionHasErrors('code');

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_unverified_user_is_sent_to_notice_on_login(): void
    {
        Mail::fake();

        $this->registerUser();
        $this->post(route('logout'));

        $this->post(route('login'), [
            'email' => 'calon@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('verification.notice'));
    }

    public function test_resend_is_rate_limited(): void
    {
        Mail::fake();

        $this->registerUser();

        Mail::assertSentCount(1);

        $this->post(route('verification.resend'))
            ->assertSessionHasErrors('code');

        Mail::assertSentCount(1);

        $this->travel(61)->seconds();

        $this->post(route('verification.resend'))
            ->assertSessionHas('success');

        Mail::assertSentCount(2);
    }

    public function test_selected_theme_survives_registration_and_verification(): void
    {
        Mail::fake();

        $theme = InvitationTheme::create([
            'name' => 'Maroon 3D',
            'slug' => 'maroon-3d',
            'category' => 'elegant',
            'is_active' => true,
        ]);

        // Klik "Gunakan Tema" dari /templates mengarah ke /register?theme_id=...
        $this->get(route('register', ['theme_id' => $theme->id]));

        $this->registerUser();

        $this->post(route('verification.verify'), ['code' => $this->codeFromMail()])
            ->assertRedirect(route('dashboard.invitations.create', ['theme_id' => $theme->id]));
    }
}
