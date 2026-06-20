<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // ADMIN
        User::create([

            'name' => 'Admin',

            'email' => 'admin@gmail.com',

            'password' => Hash::make('password'),

            'role' => 'admin'

        ]);

        // OWNER
        User::create([

            'name' => 'Owner',

            'email' => 'owner@gmail.com',

            'password' => Hash::make('password'),

            'role' => 'owner'

        ]);
    }
}