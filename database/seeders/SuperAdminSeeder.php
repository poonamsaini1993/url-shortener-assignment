<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'superadmin@yopmail.com';

        if (!User::where('email', $email)->exists()) {
            // RAW SQL INSERT (assignment requirement), compatible with SQLite/MySQL.
            DB::insert(
                "INSERT INTO users (name, email, password, created_at, updated_at)
                 VALUES (?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)",
                [
                    'Super Admin',
                    $email,
                    Hash::make('superadmin@123'),
                ]
            );
        }

        // Fetch user
        $user = User::where('email', $email)->first();

        // Assign Role
        if ($user) {
            $user->assignRole('SuperAdmin');
        }
    }
}
