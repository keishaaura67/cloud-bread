<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bakery.com'],
            [
                'name' => 'Admin Bakery',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );
    }
}
