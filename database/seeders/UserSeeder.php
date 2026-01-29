<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::truncate();

        $users = [
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@sidapeg.com',
                'password' => 'password123',  // Will be auto-hashed by model $casts
                'foto' => 'default.png',
            ],
        ];


        foreach ($users as $user) {
            User::create($user);
        }

        $this->command->info('User seeder berhasil dijalankan!');
        $this->command->info('Total users: ' . User::count());
    }
}