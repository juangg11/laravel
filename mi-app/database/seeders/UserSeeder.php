<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'sfalken@norad.com'],
            [
                'name' => 'Stephen Falken',
                'password' => Hash::make('123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'jenmack876@gmail.com'],
            [
                'name' => 'Jennifer Mack',
                'password' => Hash::make('123'),
            ]
        );
    }
}