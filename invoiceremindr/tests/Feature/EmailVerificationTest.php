<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\CustomVerifyEmail;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        Event::fake();
    }

    /** @test */
    public function email_verification_notification_is_sent_on_registration()
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'timezone' => 'UTC',
            'language' => 'en',
        ]);

        $response->assertStatus(201);

        // Check that verification notification was sent
        $user = User::where('email', 'test@example.com')->first();
        Notification::assertSentTo($user, CustomVerifyEmail::class);
    }

    /** @test */
    public function user_can_verify_email_with_valid_link()
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->id,
                'hash' => sha1($user->email),
            ]
        );

        $response = $this->get($verificationUrl);

        // Should redirect to frontend with success status
        $response->assertRedirect();
        $this->assertStringContainsString('status=success', $response->headers->get('Location'));

        // User should be verified
        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        // Verified event should be dispatched
        Event::assertDispatched(Verified::class);
    }

    /** @test */
    public function user_cannot_verify_email_with_invalid_hash()
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->id,
                'hash' => 'invalid-hash',
            ]
        );

        $response = $this->get($verificationUrl);

        // Should redirect to frontend with invalid status
        $response->assertRedirect();
        $this->assertStringContainsString('status=invalid', $response->headers->get('Location'));

        // User should not be verified
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    /** @test */
    public function user_cannot_verify_email_with_expired_link()
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->subMinutes(10), // Expired
            [
                'id' => $user->id,
                'hash' => sha1($user->email),
            ]
        );

        $response = $this->get($verificationUrl);

        // Should redirect to frontend with invalid status
        $response->assertRedirect();
        $this->assertStringContainsString('status=invalid', $response->headers->get('Location'));

        // User should not be verified
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    /** @test */
    public function already_verified_user_gets_already_verified_status()
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->id,
                'hash' => sha1($user->email),
            ]
        );

        $response = $this->get($verificationUrl);

        // Should redirect to frontend with already-verified status
        $response->assertRedirect();
        $this->assertStringContainsString('status=already-verified', $response->headers->get('Location'));
    }

    /** @test */
    public function user_can_resend_verification_email()
    {
        $user = User::factory()->unverified()->create();

        $response = $this->postJson('/api/email/verification-notification', [
            'email' => $user->email,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Verification link sent!',
            ]);

        // Check that verification notification was sent
        Notification::assertSentTo($user, CustomVerifyEmail::class);
    }

    /** @test */
    public function cannot_resend_verification_email_for_already_verified_user()
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $response = $this->postJson('/api/email/verification-notification', [
            'email' => $user->email,
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'message' => 'Email already verified.',
            ]);
    }

    /** @test */
    public function cannot_resend_verification_email_for_non_existent_user()
    {
        $response = $this->postJson('/api/email/verification-notification', [
            'email' => 'nonexistent@example.com',
        ]);

        $response->assertStatus(422);
    }

    /** @test */
    public function authenticated_user_can_check_verification_status()
    {
        $user = User::factory()->unverified()->create();
        
        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/email/verification-status');

        $response->assertStatus(200)
            ->assertJson([
                'verified' => false,
                'email' => $user->email,
            ]);
    }

    /** @test */
    public function verified_user_shows_verified_status()
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);
        
        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/email/verification-status');

        $response->assertStatus(200)
            ->assertJson([
                'verified' => true,
                'email' => $user->email,
            ]);
    }

    /** @test */
    public function unverified_user_cannot_login()
    {
        $user = User::factory()->unverified()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);

        $this->assertStringContainsString(
            'verify your email',
            $response->json('errors.email.0')
        );
    }

    /** @test */
    public function verified_user_can_login()
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'user',
                'token',
            ]);
    }

    /** @test */
    public function registration_does_not_auto_login_user()
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'timezone' => 'UTC',
            'language' => 'en',
        ]);

        $response->assertStatus(201)
            ->assertJsonMissing(['token'])
            ->assertJson([
                'message' => 'Registration successful! Please check your email to verify your account before logging in.',
            ]);
    }
}

