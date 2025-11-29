<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\EmailTemplate;
use App\Services\TemplateRendererService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EmailTemplateTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test TMP-001 */
    public function test_user_can_create_custom_email_template()
    {
        $templateData = [
            'language' => 'en',
            'template_type' => 'before_due',
            'subject' => 'Payment Reminder: {{invoice_number}}',
            'body' => 'Dear {{client_name}}, your invoice {{invoice_number}} for {{amount}} {{currency}} is due on {{due_date}}.',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/email-templates', $templateData);

        $response->assertStatus(201)
                ->assertJson([
                    'language' => 'en',
                    'template_type' => 'before_due',
                    'subject' => 'Payment Reminder: {{invoice_number}}',
                ]);

        $this->assertDatabaseHas('email_templates', [
            'user_id' => $this->user->id,
            'template_type' => 'before_due',
            'language' => 'en',
        ]);
    }

    /** @test TMP-003 */
    public function test_user_can_update_email_template()
    {
        $template = EmailTemplate::factory()->create([
            'user_id' => $this->user->id,
            'template_type' => 'before_due',
            'subject' => 'Old Subject',
            'body' => 'Old body',
        ]);

        $updateData = [
            'language' => $template->language,
            'template_type' => $template->template_type,
            'subject' => 'New Subject: {{invoice_number}}',
            'body' => 'New body for {{client_name}}',
        ];

        $response = $this->actingAs($this->user)
                         ->putJson("/api/email-templates/{$template->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'subject' => 'New Subject: {{invoice_number}}',
                    'body' => 'New body for {{client_name}}',
                ]);

        $this->assertDatabaseHas('email_templates', [
            'id' => $template->id,
            'subject' => 'New Subject: {{invoice_number}}',
        ]);
    }

    /** @test TMP-005 */
    public function test_template_validation_on_save()
    {
        $templateData = [
            'language' => 'en',
            'template_type' => 'before_due',
            'subject' => 'Payment Reminder: {{invoice_number',  // Missing closing }}
            'body' => 'Dear {{client_name}}, invoice {{unknown_placeholder}}',  // Invalid placeholder
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/email-templates', $templateData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['subject', 'body']);
    }

    /** @test TMP-006 */
    public function test_only_english_template_supported()
    {
        // Create English template
        $enTemplate = [
            'language' => 'en',
            'template_type' => 'before_due',
            'subject' => 'Payment Reminder',
            'body' => 'Your invoice is due soon.',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/email-templates', $enTemplate);

        $response->assertStatus(201);

        // Try to create German template (should fail)
        $deTemplate = [
            'language' => 'de',
            'template_type' => 'before_due',
            'subject' => 'Zahlungserinnerung',
            'body' => 'Ihre Rechnung ist bald fällig.',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/email-templates', $deTemplate);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['language']);
    }

    /** @test TMP-008 */
    public function test_modifying_system_template_creates_user_copy()
    {
        // Create system template (user_id = null)
        $systemTemplate = EmailTemplate::factory()->create([
            'user_id' => null,
            'template_type' => 'before_due',
            'subject' => 'System Template',
        ]);

        $updateData = [
            'language' => $systemTemplate->language,
            'template_type' => $systemTemplate->template_type,
            'subject' => 'User Custom Template',
            'body' => 'Custom body',
        ];

        // Update should create a copy (201 Created)
        $response = $this->actingAs($this->user)
                         ->putJson("/api/email-templates/{$systemTemplate->id}", $updateData);

        $response->assertStatus(201)
                 ->assertJson([
                     'subject' => 'User Custom Template',
                     'user_id' => $this->user->id,
                 ]);
        
        // Verify system template is unchanged
        $this->assertDatabaseHas('email_templates', [
            'id' => $systemTemplate->id,
            'subject' => 'System Template',
            'user_id' => null,
        ]);

        // Verify new user template exists
        $this->assertDatabaseHas('email_templates', [
            'user_id' => $this->user->id,
            'subject' => 'User Custom Template',
        ]);

        // Try to delete system template (should still be forbidden)
        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/email-templates/{$systemTemplate->id}");

        $response->assertStatus(403);
    }

    /** @test */
    public function test_user_can_delete_custom_template()
    {
        $template = EmailTemplate::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/email-templates/{$template->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('email_templates', [
            'id' => $template->id,
        ]);
    }

    /** @test */
    public function test_user_can_list_templates()
    {
        // Create user's custom templates with different types
        EmailTemplate::factory()->create([
            'user_id' => $this->user->id,
            'template_type' => 'before_due',
            'language' => 'en',
        ]);
        
        EmailTemplate::factory()->create([
            'user_id' => $this->user->id,
            'template_type' => 'on_due',
            'language' => 'en',
        ]);

        // Create system template
        EmailTemplate::factory()->create([
            'user_id' => null,
            'template_type' => 'overdue',
            'language' => 'en',
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson('/api/email-templates');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'language',
                            'template_type',
                            'subject',
                            'body',
                        ],
                    ],
                ]);

        // Should include both user's templates and system templates
        $this->assertGreaterThanOrEqual(3, count($response->json('data')));
    }

    /** @test */
    public function test_user_cannot_access_other_users_templates()
    {
        $otherUser = User::factory()->create();
        $otherTemplate = EmailTemplate::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        // Try to view other user's template
        $response = $this->actingAs($this->user)
                         ->getJson("/api/email-templates/{$otherTemplate->id}");

        $response->assertStatus(403);

        // Try to update other user's template
        $response = $this->actingAs($this->user)
                         ->putJson("/api/email-templates/{$otherTemplate->id}", [
                             'subject' => 'Hacked',
                             'body' => 'Hacked',
                             'language' => 'en',
                             'template_type' => 'before_due',
                         ]);

        $response->assertStatus(403);

        // Try to delete other user's template
        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/email-templates/{$otherTemplate->id}");

        $response->assertStatus(403);
    }

    /** @test */
    public function test_template_type_validation()
    {
        $templateData = [
            'language' => 'en',
            'template_type' => 'invalid_type',
            'subject' => 'Test Subject',
            'body' => 'Test body',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/email-templates', $templateData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['template_type']);
    }

    /** @test */
    public function test_language_validation()
    {
        // Test invalid language code
        $templateData = [
            'language' => 'invalid',
            'template_type' => 'before_due',
            'subject' => 'Test Subject',
            'body' => 'Test body',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/email-templates', $templateData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['language']);

        // Test German language (no longer supported)
        $deTemplateData = [
            'language' => 'de',
            'template_type' => 'before_due',
            'subject' => 'Test Subject',
            'body' => 'Test body',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/email-templates', $deTemplateData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['language']);
    }

    /** @test */
    public function test_template_preview_renders_placeholders()
    {
        $previewData = [
            'subject' => 'Invoice {{invoice_number}} - {{amount}} {{currency}}',
            'body' => 'Dear {{client_name}}, your invoice {{invoice_number}} for {{amount}} {{currency}} is due on {{due_date}}.',
            'invoice_number' => 'INV-2024-001',
            'client_name' => 'John Doe',
            'amount' => '1,500.00',
            'currency' => 'EUR',
            'due_date' => '2024-02-15',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/email-templates/preview', $previewData);

        $response->assertStatus(200)
                ->assertJson([
                    'subject' => 'Invoice INV-2024-001 - 1,500.00 EUR',
                    'body' => 'Dear John Doe, your invoice INV-2024-001 for 1,500.00 EUR is due on 2024-02-15.',
                ]);
    }

    /** @test */
    public function test_cannot_create_duplicate_template_for_same_language_and_type()
    {
        EmailTemplate::factory()->create([
            'user_id' => $this->user->id,
            'language' => 'en',
            'template_type' => 'before_due',
        ]);

        $templateData = [
            'language' => 'en',
            'template_type' => 'before_due',
            'subject' => 'Duplicate',
            'body' => 'Duplicate',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/email-templates', $templateData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['template_type']);
    }
}
