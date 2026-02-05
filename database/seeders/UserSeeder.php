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
            'name' => 'Ellington machado de paula',
            'email' => 'ellington@example.com',
            'password' => Hash::make('12345678'),
        ]);

        User::create([
            'name' => 'Mara Lidia Araujo chaves',
            'email' => 'mara@example.com',
            'password' => Hash::make('12345678'),
        ]);
    }
}
