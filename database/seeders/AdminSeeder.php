<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin already exists
        if (User::where('usertype', 'admin')->exists()) {
            $this->command->info('Admin user already exists. Skipping...');
            return;
        }

        // Create the first admin user
        User::create([
            'name' => 'Admin User',
            'username' => 'mimin gisyotravel',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin.gisyotravel'), // Change this in production!
            'phone_number' => null,
            'country' => null,
            'usertype' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->command->info('Admin user created successfully!');
        $this->command->info('Username: mimin gisyotravel');
        $this->command->info('Email: admin@gmail.com');
        $this->command->info('Password: admin.gisyotravel');
        $this->command->warn('Please change the password after first login!');
    }
}
