<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create or get test user
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => \Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            DefaultEmailTemplateSeeder::class,
            DefaultPlansSeeder::class,
        ]);

        // Create default reminder schedule for the test user
        $this->call(DefaultReminderScheduleSeeder::class, false, ['user' => $user]);
    }
}
