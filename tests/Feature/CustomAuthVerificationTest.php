<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class CustomAuthVerificationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('remember_token')->nullable();
            $table->string('role')->default('customer');
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table): void {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function test_registration_sends_verification_notification(): void
    {
        Notification::fake();

        $this->post(route('register'), [
            'first_name' => 'Taylor',
            'last_name' => 'Rider',
            'email' => 'taylor@example.com',
            'phone' => '1234567890',
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $user = User::query()->where('email', 'taylor@example.com')->firstOrFail();

        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_unverified_users_are_sent_to_verification_and_blocked_from_booking(): void
    {
        $user = $this->createUser();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'SecurePass123',
        ])->assertRedirect(route('verification.notice'));

        $this->post(route('booking.store'), [])
            ->assertRedirect(route('verification.notice'));

        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Resend Verification Email');
    }

    public function test_signed_verification_link_marks_the_account_verified(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            [
                'id' => $user->id,
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        $this->get($verificationUrl)
            ->assertRedirect('/')
            ->assertSessionHas('success');

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_password_broker_sends_and_accepts_a_reset_token(): void
    {
        Notification::fake();
        $user = $this->createUser();

        $this->get(route('password.request'))->assertOk();

        $this->post(route('password.email'), [
            'email' => $user->email,
        ])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);

        $token = Password::createToken($user);

        $this->get(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]))->assertOk()
            ->assertSee('Reset Password');

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewSecurePass123',
            'password_confirmation' => 'NewSecurePass123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertTrue(
            Hash::check('NewSecurePass123', $user->fresh()->password)
        );
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $user->email,
        ]);
    }

    private function createUser(): User
    {
        return User::query()->create([
            'first_name' => 'Taylor',
            'last_name' => 'Rider',
            'email' => 'taylor-' . uniqid() . '@example.com',
            'phone' => '1234567890',
            'password' => Hash::make('SecurePass123'),
        ]);
    }
}
