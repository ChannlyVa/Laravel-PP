<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find or create the 'admin' role
        $adminRole = Role::firstOrCreate(['role_name' => 'admin']);

        // Create an admin user if not exists
        $adminUser = User::with('role')->firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin1234'),
                'status' => 1,
                'role_id' => $adminRole->id,
            ]
        );

        // Assign the 'admin' role to the admin user
        if (!$adminUser->hasRole('admin')) {
            $adminUser->role_id = $adminRole->id;
            $adminUser->save();
        }
    }
}
