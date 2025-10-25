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
        Schema::table('invoice_reminders_sent', function (Blueprint $table) {
            // Drop the unique constraint to allow duplicate reminders
            $table->dropUnique(['invoice_id', 'day_offset']);
            
            // Add new fields
            $table->boolean('is_manual')->default(false)->after('status');
            $table->string('reminder_description')->nullable()->after('is_manual');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoice_reminders_sent', function (Blueprint $table) {
            // Restore the unique constraint
            $table->unique(['invoice_id', 'day_offset']);
            
            // Drop the new fields
            $table->dropColumn(['is_manual', 'reminder_description']);
        });
    }
};
