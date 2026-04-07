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
        Schema::table('project_applications', function (Blueprint $table) {
            $table->boolean('is_direct_invite')->default(false)->after('status');
        });
        
        // Note: Adding 'invited' to enum usually requires raw SQL or a fresh migration.
        // For now, we will use the is_direct_invite flag to represent this state.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_applications', function (Blueprint $table) {
            $table->dropColumn(['is_direct_invite']);
        });
    }
};
