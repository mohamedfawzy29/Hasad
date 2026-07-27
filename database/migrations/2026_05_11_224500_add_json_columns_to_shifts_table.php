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
        Schema::table('shifts', function (Blueprint $table) {
            // Check if columns exist before adding (safeguard)
            if (!Schema::hasColumn('shifts', 'volunteers')) {
                $table->json('volunteers')->nullable()->after('admin_id');
            }
            if (!Schema::hasColumn('shifts', 'tasks')) {
                $table->json('tasks')->nullable()->after('volunteers');
            }
            if (!Schema::hasColumn('shifts', 'hours')) {
                // Not strictly needed in DB if derived, but user might want it 
                // for historical reasons or if the model logic changes.
                // However, I'll stick to the derived model logic we have.
            }
            
            // Remove volunteer_id if it still exists
            if (Schema::hasColumn('shifts', 'volunteer_id')) {
                $table->dropForeign(['volunteer_id']);
                $table->dropColumn('volunteer_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shifts', function (Blueprint $table) {
            $table->dropColumn(['volunteers', 'tasks']);
            $table->foreignId('volunteer_id')->nullable()->constrained('volunteers', 'member_id')->cascadeOnDelete();
        });
    }
};
