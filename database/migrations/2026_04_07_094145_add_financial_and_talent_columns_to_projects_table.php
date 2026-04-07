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
        Schema::table('projects', function (Blueprint $table) {
            $table->foreignId('talent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('escrow_amount', 15, 2)->default(0);
            
            // To make status flexible for "revision_requested", we change it to string
            $table->string('status')->default('published')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['talent_id']);
            $table->dropColumn(['talent_id', 'escrow_amount']);
            
            // Revert status to enum (Note: this might fail if data contains non-enum values)
            $table->enum('status', ['draft', 'published', 'in review', 'in progress', 'completed', 'cancelled'])->default('published')->change();
        });
    }
};
