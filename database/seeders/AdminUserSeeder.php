<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@hotel.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Receptionist
        User::updateOrCreate(
            ['email' => 'reception@hotel.com'],
            [
                'name' => 'Receptionist',
                'password' => Hash::make('reception123'),
                'role' => 'receptionist',
                'is_active' => true,
            ]
        );

        // Manager
        User::updateOrCreate(
            ['email' => 'manager@hotel.com'],
            [
                'name' => 'Manager',
                'password' => Hash::make('manager123'),
                'role' => 'manager',
                'is_active' => true,
            ]
        );

        // Housekeeping
        User::updateOrCreate(
            ['email' => 'housekeeping@hotel.com'],
            [
                'name' => 'Housekeeping',
                'password' => Hash::make('house123'),
                'role' => 'housekeeping',
                'is_active' => true,
            ]
        );

        // Accountant
        User::updateOrCreate(
            ['email' => 'accountant@hotel.com'],
            [
                'name' => 'Accountant',
                'password' => Hash::make('account123'),
                'role' => 'accountant',
                'is_active' => true,
            ]
        );
    }
}