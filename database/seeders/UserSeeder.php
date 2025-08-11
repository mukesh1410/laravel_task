<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            [
                'name' => 'mukesh',
                'email' => 'mukesh@gmail.com',
                'password' => Hash::make(123), 
            ],
        ]);

        $users->each(function ($user) {
            User::create($user); // Create a new User model for each entry
        });
    }
}
