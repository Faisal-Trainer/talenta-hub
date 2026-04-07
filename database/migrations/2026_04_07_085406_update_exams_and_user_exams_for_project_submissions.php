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
        Schema::table('exams', function (Blueprint $table) {
            $table->text('project_instructions')->nullable();
            $table->boolean('reward_level_up')->default(false);
        });

        Schema::table('user_exams', function (Blueprint $table) {
            $table->string('submission_link')->nullable();
            $table->string('submission_file')->nullable();
            $table->text('admin_feedback')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn(['project_instructions', 'reward_level_up']);
        });

        Schema::table('user_exams', function (Blueprint $table) {
            $table->dropColumn(['submission_link', 'submission_file', 'admin_feedback']);
        });
    }
};
