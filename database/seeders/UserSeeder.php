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
            ['email' => 'admin@khidmah.test'],
            [
                'name' => 'Admin KHIDMAH',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'bendahara@khidmah.test'],
            [
                'name' => 'Bendahara KHIDMAH',
                'password' => Hash::make('password'),
                'role' => 'bendahara',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pimpinan@khidmah.test'],
            [
                'name' => 'Pimpinan MQ',
                'password' => Hash::make('password'),
                'role' => 'pimpinan',
            ]
        );
    }
}
