<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin OhSure',
            'email'    => 'admin@ohsure.test',
            'role'     => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name'     => 'Pengunjung OhSure',
            'email'    => 'user@ohsure.test',
            'role'     => 'user',
            'password' => Hash::make('password'),
        ]);
    }
}