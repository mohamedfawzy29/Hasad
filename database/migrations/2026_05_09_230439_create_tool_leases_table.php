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
        Schema::create('tool_leases', function (Blueprint $table) {
            $table->foreignId('contract_id')->primary()->constrained('lease_contracts')->cascadeOnDelete();
            $table->foreignId('tool_id')->constrained('inventory_items')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained(table: 'members', column: 'user_id')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tool_leases');
    }
};
