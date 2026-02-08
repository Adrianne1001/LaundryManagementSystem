<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123!'),
            'role' => 'Admin',
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // Create staff users
        User::create([
            'name' => 'John Staff',
            'email' => 'staff1@example.com',
            'password' => bcrypt('staff123!'),
            'role' => 'Staff',
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        User::create([
            'name' => 'Jane Staff',
            'email' => 'staff2@example.com',
            'password' => bcrypt('staff123!'),
            'role' => 'Staff',
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // Create customer users
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => "Customer $i",
                'email' => "customer$i@example.com",
                'password' => bcrypt('customer123!'),
                'role' => 'Customer',
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ]);
        }
    }
}
