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
        Schema::create('reminder_schedule_offsets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reminder_schedule_id')->constrained()->onDelete('cascade');
            $table->integer('day_offset'); // e.g., -7, 0, 7, 14, 21
            $table->string('template_type'); // before_due, on_due, overdue
            $table->timestamps();
            
            $table->index('reminder_schedule_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminder_schedule_offsets');
    }
};
