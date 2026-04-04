<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        Permission::firstOrCreate(['name' => 'create-projects']);
        Permission::firstOrCreate(['name' => 'approve-projects']);

        $umkm = Role::findByName('umkm');
        if ($umkm) $umkm->givePermissionTo('create-projects');

        $admin = Role::findByName('admin');
        if ($admin) $admin->givePermissionTo(['approve-projects', 'create-projects']);
    }
}
