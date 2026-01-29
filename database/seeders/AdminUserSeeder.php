<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'adminku'],
            [
                'name' => 'Administrator',
                'email' => 'adminku@sidapeg.com',
                'password' => Hash::make('adminku123'),
                'role' => 'admin',
                'foto' => 'default.png',
            ]
        );
    }
}
