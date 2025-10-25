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
        Schema::table('reminder_schedules', function (Blueprint $table) {
            $table->time('default_send_time')->default('09:00:00')->after('is_active');
            $table->boolean('skip_weekends')->default(false)->after('default_send_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reminder_schedules', function (Blueprint $table) {
            $table->dropColumn(['default_send_time', 'skip_weekends']);
        });
    }
};
