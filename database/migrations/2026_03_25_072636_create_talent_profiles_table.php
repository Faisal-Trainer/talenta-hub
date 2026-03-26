<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('talent_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('headline')->nullable();
            $table->json('skill_tags')->nullable();
            $table->text('bio')->nullable();
            $table->string('location')->nullable();
            $table->enum('availability', ['available', 'busy', 'unavailable'])->default('available');
            $table->integer('completed_project_count')->default(0);
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('talent_profiles');
    }
};
