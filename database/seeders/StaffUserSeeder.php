<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffUserSeeder extends Seeder
{
    public function run(): void
    {
        $staffAccounts = [
            [
                'name' => 'Owner Satik Cafe',
                'email' => 'owner@satikcafe.test',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ],
            [
                'name' => 'Head Barista Satik',
                'email' => 'headbarista@satikcafe.test',
                'password' => Hash::make('password123'),
                'role' => 'head_barista',
            ],
            [
                'name' => 'Barista Satik',
                'email' => 'barista@satikcafe.test',
                'password' => Hash::make('password123'),
                'role' => 'barista',
            ],
        ];

        foreach ($staffAccounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                    'role' => $account['role'],
                ]
            );
        }
    }
}