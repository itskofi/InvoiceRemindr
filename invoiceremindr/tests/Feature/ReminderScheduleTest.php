<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ReminderSchedule;
use App\Models\ReminderScheduleOffset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ReminderScheduleTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test SCH-001 */
    public function test_user_can_create_reminder_schedule_with_offsets()
    {
        $scheduleData = [
            'name' => 'Standard Payment Reminder',
            'description' => 'Default reminder schedule for invoices',
            'is_default' => true,
            'is_active' => true,
            'default_send_time' => '09:00:00',
            'skip_weekends' => true,
            'offsets' => [
                [
                    'day_offset' => 7,
                    'template_type' => 'before_due',
                    'send_time' => '09:00:00',
                ],
                [
                    'day_offset' => 0,
                    'template_type' => 'on_due',
                    'send_time' => '10:00:00',
                ],
                [
                    'day_offset' => -7,
                    'template_type' => 'overdue',
                    'send_time' => '09:00:00',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/reminder-schedules', $scheduleData);

        $response->assertStatus(201)
                ->assertJson([
                    'name' => 'Standard Payment Reminder',
                    'is_default' => true,
                ]);

        $this->assertDatabaseHas('reminder_schedules', [
            'user_id' => $this->user->id,
            'name' => 'Standard Payment Reminder',
        ]);

        $schedule = ReminderSchedule::where('user_id', $this->user->id)->first();
        $this->assertCount(3, $schedule->offsets);
    }

    /** @test SCH-002 */
    public function test_user_can_list_reminder_schedules()
    {
        ReminderSchedule::factory()->count(2)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson('/api/reminder-schedules');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'description',
                            'is_default',
                            'is_active',
                            'offsets',
                        ],
                    ],
                ]);

        $this->assertCount(2, $response->json('data'));
    }

    /** @test SCH-003 */
    public function test_user_can_update_reminder_schedule()
    {
        $schedule = ReminderSchedule::factory()->create([
            'user_id' => $this->user->id,
            'name' => 'Old Schedule',
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $schedule->id,
            'day_offset' => 7,
        ]);

        $updateData = [
            'name' => 'Updated Schedule',
            'description' => 'Updated description',
            'is_active' => false,
            'offsets' => [
                [
                    'day_offset' => 14,
                    'template_type' => 'before_due',
                    'send_time' => '08:00:00',
                ],
                [
                    'day_offset' => 0,
                    'template_type' => 'on_due',
                    'send_time' => '09:00:00',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
                         ->putJson("/api/reminder-schedules/{$schedule->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'name' => 'Updated Schedule',
                    'is_active' => false,
                ]);

        $this->assertDatabaseHas('reminder_schedules', [
            'id' => $schedule->id,
            'name' => 'Updated Schedule',
        ]);

        $schedule->refresh();
        $this->assertCount(2, $schedule->offsets);
    }

    /** @test SCH-005 */
    public function test_setting_default_schedule_unmarks_other_schedules()
    {
        $oldDefault = ReminderSchedule::factory()->create([
            'user_id' => $this->user->id,
            'is_default' => true,
        ]);

        $newSchedule = ReminderSchedule::factory()->create([
            'user_id' => $this->user->id,
            'is_default' => false,
        ]);

        $response = $this->actingAs($this->user)
                         ->putJson("/api/reminder-schedules/{$newSchedule->id}", [
                             'name' => $newSchedule->name,
                             'is_default' => true,
                         ]);

        $response->assertStatus(200)
                ->assertJson([
                    'is_default' => true,
                ]);

        // Old default should be unmarked
        $oldDefault->refresh();
        $this->assertFalse($oldDefault->is_default);

        // New schedule should be marked as default
        $newSchedule->refresh();
        $this->assertTrue($newSchedule->is_default);
    }

    /** @test SCH-006 */
    public function test_user_can_create_schedule_offsets()
    {
        $schedule = ReminderSchedule::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $scheduleData = [
            'name' => $schedule->name,
            'offsets' => [
                [
                    'day_offset' => 7,
                    'template_type' => 'before_due',
                    'send_time' => '09:00:00',
                ],
                [
                    'day_offset' => 3,
                    'template_type' => 'before_due',
                    'send_time' => '09:00:00',
                ],
                [
                    'day_offset' => 0,
                    'template_type' => 'on_due',
                    'send_time' => '10:00:00',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
                         ->putJson("/api/reminder-schedules/{$schedule->id}", $scheduleData);

        $response->assertStatus(200);

        $schedule->refresh();
        $this->assertCount(3, $schedule->offsets);

        $this->assertDatabaseHas('reminder_schedule_offsets', [
            'reminder_schedule_id' => $schedule->id,
            'day_offset' => 7,
            'template_type' => 'before_due',
        ]);
    }

    /** @test SCH-007 */
    public function test_validate_offset_data()
    {
        $scheduleData = [
            'name' => 'Test Schedule',
            'offsets' => [
                [
                    'day_offset' => 'invalid', // Should be integer
                    'template_type' => 'invalid_type', // Invalid type
                    'send_time' => 'invalid', // Invalid time format
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/reminder-schedules', $scheduleData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors([
                    'offsets.0.day_offset',
                    'offsets.0.template_type',
                    'offsets.0.send_time',
                ]);
    }

    /** @test SCH-008 */
    public function test_user_can_only_access_their_own_schedules()
    {
        $otherUser = User::factory()->create();
        $otherSchedule = ReminderSchedule::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        // Try to view other user's schedule
        $response = $this->actingAs($this->user)
                         ->getJson("/api/reminder-schedules/{$otherSchedule->id}");

        $response->assertStatus(403);

        // Try to update other user's schedule
        $response = $this->actingAs($this->user)
                         ->putJson("/api/reminder-schedules/{$otherSchedule->id}", [
                             'name' => 'Hacked Schedule',
                         ]);

        $response->assertStatus(403);

        // Try to delete other user's schedule
        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/reminder-schedules/{$otherSchedule->id}");

        $response->assertStatus(403);
    }

    /** @test */
    public function test_user_can_delete_non_default_schedule()
    {
        $schedule = ReminderSchedule::factory()->create([
            'user_id' => $this->user->id,
            'is_default' => false,
        ]);

        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/reminder-schedules/{$schedule->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('reminder_schedules', [
            'id' => $schedule->id,
        ]);
    }

    /** @test */
    public function test_cannot_delete_default_schedule()
    {
        $schedule = ReminderSchedule::factory()->create([
            'user_id' => $this->user->id,
            'is_default' => true,
        ]);

        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/reminder-schedules/{$schedule->id}");

        $response->assertStatus(400)
                ->assertJson([
                    'message' => 'Cannot delete the default reminder schedule',
                ]);
    }

    /** @test */
    public function test_schedule_creation_validates_template_type()
    {
        $scheduleData = [
            'name' => 'Test Schedule',
            'offsets' => [
                [
                    'day_offset' => 7,
                    'template_type' => 'invalid_type',
                    'send_time' => '09:00',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/reminder-schedules', $scheduleData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['offsets.0.template_type']);
    }

    /** @test */
    public function test_schedule_creation_validates_send_time_format()
    {
        $scheduleData = [
            'name' => 'Test Schedule',
            'offsets' => [
                [
                    'day_offset' => 7,
                    'template_type' => 'before_due',
                    'send_time' => '25:00', // Invalid hour
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/reminder-schedules', $scheduleData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['offsets.0.send_time']);
    }
}
