<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SmtpSettingsTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test SMTP-001 */
    public function test_user_can_save_smtp_settings()
    {
        $smtpData = [
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@gmail.com',
            'smtp_password' => 'secure_password123',
            'smtp_encryption' => 'tls',
            'smtp_from_address' => 'test@gmail.com',
            'smtp_from_name' => 'Test Company',
        ];

        $response = $this->actingAs($this->user)
                         ->putJson('/api/settings/smtp', $smtpData);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'SMTP settings updated successfully',
                ]);

        $this->assertDatabaseHas('users', [
            'id' => $this->user->id,
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@gmail.com',
            'smtp_encryption' => 'tls',
        ]);
    }

    /** @test SMTP-002 */
    public function test_user_can_get_smtp_settings()
    {
        $this->user->update([
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@gmail.com',
            'smtp_password' => 'encrypted_password',
            'smtp_encryption' => 'tls',
            'smtp_from_address' => 'test@gmail.com',
            'smtp_from_name' => 'Test Company',
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson('/api/settings/smtp');

        $response->assertStatus(200)
                ->assertJson([
                    'smtp_host' => 'smtp.gmail.com',
                    'smtp_port' => 587,
                    'smtp_username' => 'test@gmail.com',
                    'smtp_encryption' => 'tls',
                    'smtp_from_address' => 'test@gmail.com',
                    'smtp_from_name' => 'Test Company',
                ])
                ->assertJsonMissing(['smtp_password']); // Password should not be returned
    }

    /** @test SMTP-003 */
    public function test_user_can_test_smtp_connection()
    {
        Mail::fake();

        $this->user->update([
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@gmail.com',
            'smtp_password' => 'password',
            'smtp_encryption' => 'tls',
            'smtp_from_address' => 'test@gmail.com',
        ]);

        $testData = [
            'test_email' => 'recipient@example.com',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/settings/smtp/test', $testData);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Test email sent successfully',
                ]);
    }

    /** @test SMTP-004 */
    public function test_user_can_update_smtp_settings()
    {
        $this->user->update([
            'smtp_host' => 'smtp.old.com',
            'smtp_port' => 465,
            'smtp_username' => 'old@example.com',
            'smtp_encryption' => 'ssl',
        ]);

        $updateData = [
            'smtp_host' => 'smtp.new.com',
            'smtp_port' => 587,
            'smtp_username' => 'new@example.com',
            'smtp_password' => 'new_password',
            'smtp_encryption' => 'tls',
            'smtp_from_address' => 'new@example.com',
        ];

        $response = $this->actingAs($this->user)
                         ->putJson('/api/settings/smtp', $updateData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('users', [
            'id' => $this->user->id,
            'smtp_host' => 'smtp.new.com',
            'smtp_port' => 587,
            'smtp_username' => 'new@example.com',
            'smtp_encryption' => 'tls',
        ]);
    }

    /** @test SMTP-005 */
    public function test_smtp_encryption_options_are_validated()
    {
        // Test TLS
        $response = $this->actingAs($this->user)
                         ->putJson('/api/settings/smtp', [
                             'smtp_host' => 'smtp.test.com',
                             'smtp_port' => 587,
                             'smtp_username' => 'test@test.com',
                             'smtp_password' => 'password',
                             'smtp_encryption' => 'tls',
                             'smtp_from_address' => 'test@test.com',
                         ]);

        $response->assertStatus(200);

        // Test SSL
        $response = $this->actingAs($this->user)
                         ->putJson('/api/settings/smtp', [
                             'smtp_host' => 'smtp.test.com',
                             'smtp_port' => 465,
                             'smtp_username' => 'test@test.com',
                             'smtp_password' => 'password',
                             'smtp_encryption' => 'ssl',
                             'smtp_from_address' => 'test@test.com',
                         ]);

        $response->assertStatus(200);

        // Test none
        $response = $this->actingAs($this->user)
                         ->putJson('/api/settings/smtp', [
                             'smtp_host' => 'smtp.test.com',
                             'smtp_port' => 25,
                             'smtp_username' => 'test@test.com',
                             'smtp_password' => 'password',
                             'smtp_encryption' => 'none',
                             'smtp_from_address' => 'test@test.com',
                         ]);

        $response->assertStatus(200);

        // Test invalid
        $response = $this->actingAs($this->user)
                         ->putJson('/api/settings/smtp', [
                             'smtp_host' => 'smtp.test.com',
                             'smtp_port' => 587,
                             'smtp_username' => 'test@test.com',
                             'smtp_password' => 'password',
                             'smtp_encryption' => 'invalid',
                             'smtp_from_address' => 'test@test.com',
                         ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['smtp_encryption']);
    }

    /** @test SMTP-006 */
    public function test_smtp_password_is_stored_encrypted()
    {
        $plainPassword = 'my_secure_password123';

        $smtpData = [
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_password' => $plainPassword,
            'smtp_encryption' => 'tls',
            'smtp_from_address' => 'test@test.com',
        ];

        $response = $this->actingAs($this->user)
                         ->putJson('/api/settings/smtp', $smtpData);

        $response->assertStatus(200);

        // Refresh user from database
        $this->user->refresh();

        // Password should be encrypted (not stored in plain text)
        $this->assertNotEquals($plainPassword, $this->user->smtp_password);
        
        // Password field should exist and not be null
        $this->assertNotNull($this->user->smtp_password);
    }

    /** @test SMTP-007 */
    public function test_invalid_smtp_config_is_handled_gracefully()
    {
        Mail::fake();

        $this->user->update([
            'smtp_host' => 'invalid.smtp.server.com',
            'smtp_port' => 9999,
            'smtp_username' => 'invalid@example.com',
            'smtp_password' => 'wrong_password',
            'smtp_encryption' => 'tls',
        ]);

        $testData = [
            'test_email' => 'recipient@example.com',
        ];

        // Mock Mail to throw exception
        Mail::shouldReceive('send')
            ->andThrow(new \Exception('SMTP connection failed'));

        $response = $this->actingAs($this->user)
                         ->postJson('/api/settings/smtp/test', $testData);

        $response->assertStatus(500)
                ->assertJson([
                    'message' => 'Failed to send test email',
                ]);
    }

    /** @test */
    public function test_smtp_settings_require_valid_port()
    {
        $smtpData = [
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 99999, // Invalid port
            'smtp_username' => 'test@test.com',
            'smtp_encryption' => 'tls',
        ];

        $response = $this->actingAs($this->user)
                         ->putJson('/api/settings/smtp', $smtpData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['smtp_port']);
    }

    /** @test */
    public function test_smtp_settings_require_valid_email_format()
    {
        $smtpData = [
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'invalid-email',
            'smtp_from_address' => 'also-invalid',
            'smtp_encryption' => 'tls',
        ];

        $response = $this->actingAs($this->user)
                         ->putJson('/api/settings/smtp', $smtpData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['smtp_username', 'smtp_from_address']);
    }

    /** @test */
    public function test_smtp_host_is_required()
    {
        $smtpData = [
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_encryption' => 'tls',
        ];

        $response = $this->actingAs($this->user)
                         ->putJson('/api/settings/smtp', $smtpData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['smtp_host']);
    }

    /** @test */
    public function test_can_update_smtp_settings_without_changing_password()
    {
        $this->user->update([
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_password' => 'encrypted_old_password',
            'smtp_encryption' => 'tls',
            'smtp_from_address' => 'test@test.com',
        ]);

        $updateData = [
            'smtp_host' => 'smtp.new.com',
            'smtp_port' => 465,
            'smtp_username' => 'new@test.com',
            // No password field - should keep existing password
            'smtp_encryption' => 'ssl',
            'smtp_from_address' => 'new@test.com',
        ];

        $response = $this->actingAs($this->user)
                         ->putJson('/api/settings/smtp', $updateData);

        $response->assertStatus(200);

        $this->user->refresh();
        
        // Password should remain unchanged
        $this->assertEquals('encrypted_old_password', $this->user->smtp_password);
        
        // Other fields should be updated
        $this->assertEquals('smtp.new.com', $this->user->smtp_host);
        $this->assertEquals(465, $this->user->smtp_port);
    }
}
