<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@requisition.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin', // We'll add this field in a migration
            'email_verified_at' => now(),
        ]);
    }
}