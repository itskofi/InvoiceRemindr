<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reminder_schedule_offsets', function (Blueprint $table) {
            // Add time field for when to send reminder on that day (default 09:00)
            $table->time('send_time')->default('09:00:00')->after('template_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reminder_schedule_offsets', function (Blueprint $table) {
            $table->dropColumn('send_time');
        });
    }
};
