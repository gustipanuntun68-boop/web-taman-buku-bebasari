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
            ['email' => 'admin@bebasari.com'],
            [
                'name' => 'Admin Bebasari',
                'password' => Hash::make('Bebasari123!'),
            ]
        );
    }
}
