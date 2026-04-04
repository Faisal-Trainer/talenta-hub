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
        // 1. Create Roles if they don't exist
        $roles = ['admin', 'talent', 'umkm'];
        foreach ($roles as $roleName) {
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // 2. Migrate existing user roles to Spatie
        $users = \Illuminate\Support\Facades\DB::table('users')->whereNotNull('role')->get();
        foreach ($users as $userData) {
            $user = \App\Models\User::find($userData->id);
            if ($user && in_array($userData->role, $roles)) {
                $user->assignRole($userData->role);
            }
        }

        // 3. Drop the old enum column
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->nullable();
        });
        
        // Try to restore data based on Spatie roles
        $users = \App\Models\User::all();
        foreach ($users as $user) {
            if ($user->hasRole('admin')) {
                \Illuminate\Support\Facades\DB::table('users')->where('id', $user->id)->update(['role' => 'admin']);
            } elseif ($user->hasRole('umkm')) {
                \Illuminate\Support\Facades\DB::table('users')->where('id', $user->id)->update(['role' => 'umkm']);
            } else {
                \Illuminate\Support\Facades\DB::table('users')->where('id', $user->id)->update(['role' => 'talent']);
            }
        }
    }
};
