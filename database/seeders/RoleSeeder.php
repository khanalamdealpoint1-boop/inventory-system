<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'name' => 'admin',
            'description' => 'Full access to all features',
        ]);

        Role::create([
            'name' => 'staff',
            'description' => 'Limited access to sales and purchases',
        ]);

        Role::create([
            'name' => 'viewer',
            'description' => 'Read-only access',
        ]);
    }
}