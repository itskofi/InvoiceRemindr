<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reminder_schedule_offsets', function (Blueprint $table) {
            // Make send_time nullable so it can fall back to schedule's default_send_time
            $table->time('send_time')->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Update existing NULL values to default before making it NOT NULL
        DB::table('reminder_schedule_offsets')
            ->whereNull('send_time')
            ->update(['send_time' => '09:00:00']);

        Schema::table('reminder_schedule_offsets', function (Blueprint $table) {
            // Revert to NOT NULL with default
            $table->time('send_time')->nullable(false)->default('09:00:00')->change();
        });
    }
};
