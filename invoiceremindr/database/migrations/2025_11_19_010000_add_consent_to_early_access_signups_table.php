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
        Schema::table('early_access_signups', function (Blueprint $table) {
            if (! Schema::hasColumn('early_access_signups', 'agreed')) {
                $table->boolean('agreed')->default(false)->after('email');
            }
            if (! Schema::hasColumn('early_access_signups', 'agreed_at')) {
                $table->timestamp('agreed_at')->nullable()->after('agreed');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('early_access_signups', function (Blueprint $table) {
            if (Schema::hasColumn('early_access_signups', 'agreed_at')) {
                $table->dropColumn('agreed_at');
            }
            if (Schema::hasColumn('early_access_signups', 'agreed')) {
                $table->dropColumn('agreed');
            }
        });
    }
};
