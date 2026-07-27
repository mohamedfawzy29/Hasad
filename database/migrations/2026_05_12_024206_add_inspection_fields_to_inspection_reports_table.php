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
        Schema::table('inspection_reports', function (Blueprint $table) {
            $table->foreignId('request_id')->nullable()->constrained('requests')->onDelete('cascade');
            $table->foreignId('engineer_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->text('findings')->nullable();
            $table->text('recommendations')->nullable();
            $table->string('status')->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_reports', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['request_id']);
            $table->dropForeignKeyIfExists(['engineer_id']);
            $table->dropColumn(['request_id', 'engineer_id', 'findings', 'recommendations', 'status']);
        });
    }
};
