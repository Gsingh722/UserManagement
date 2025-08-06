<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call(RoleSeeder::class);

        // Create admin user
        $adminUser = User::create([
            // 'name' => 'admin',
            'name' => 'Administrator',
            'email' => 'admin@mailinator.com',
            'address' => '123 Admin Street, Admin City, AC 12345',
            'password' => bcrypt('admin@123'),
            'email_verified_at' => now(),
        ]);

        // Assign Administrator role to admin user
        $adminRole = \App\Models\Role::where('name', 'Administrator')->first();
        if ($adminRole) {
            $adminUser->roles()->attach($adminRole->id);
        }

    }
}
