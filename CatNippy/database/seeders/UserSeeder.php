<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        $users = [
            [
                'name' => 'Johnny Copperleg',
                'email' => 'johnny.copperleg@catnippy.com',
                'is_admin' => true,
                'verified' => true,
                'joined_days_ago' => 240,
            ],
            [
                'name' => 'Emma Wilson',
                'email' => 'emma.wilson@gmail.com',
                'is_admin' => false,
                'verified' => true,
                'joined_days_ago' => 190,
            ],
            [
                'name' => 'Oliver Bennett',
                'email' => 'oliver.bennett@outlook.com',
                'is_admin' => false,
                'verified' => true,
                'joined_days_ago' => 145,
            ],
            [
                'name' => 'Sophia Carter',
                'email' => 'sophia.carter@yahoo.com',
                'is_admin' => false,
                'verified' => false,
                'joined_days_ago' => 90,
            ],
            [
                'name' => 'James Mitchell',
                'email' => 'james.mitchell@gmail.com',
                'is_admin' => false,
                'verified' => true,
                'joined_days_ago' => 68,
            ],
            [
                'name' => 'Charlotte Davis',
                'email' => 'charlotte.davis@outlook.com',
                'is_admin' => false,
                'verified' => true,
                'joined_days_ago' => 42,
            ],
            [
                'name' => 'Henry Thompson',
                'email' => 'henry.thompson@icloud.com',
                'is_admin' => false,
                'verified' => false,
                'joined_days_ago' => 18,
            ],
            [
                'name' => 'Amelia Robinson',
                'email' => 'amelia.robinson@gmail.com',
                'is_admin' => false,
                'verified' => true,
                'joined_days_ago' => 5,
            ],
        ];

        foreach ($users as $data) {
            $joinedAt = now()->subDays($data['joined_days_ago']);

            $user = User::firstOrNew([
                'email' => $data['email'],
            ]);

            $user->forceFill([
                'name' => $data['name'],
                'password' => $password,
                'avatar_path' => null,
                'is_admin' => $data['is_admin'],
                'email_verified_at' => $data['verified']
                    ? $joinedAt
                    : null,
                'created_at' => $joinedAt,
                'updated_at' => $joinedAt,
            ]);

            $user->save();
        }
    }
}