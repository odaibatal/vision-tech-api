<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'أحمد العتيبي',
                'email' => 'admin@vision.tech',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'avatar' => 'https://i.pravatar.cc/150?img=11',
                'status' => 'active',
            ],
            [
                'name' => 'محمد الأحمد',
                'email' => 'editor@vision.tech',
                'password' => Hash::make('password123'),
                'role' => 'editor',
                'avatar' => 'https://i.pravatar.cc/150?img=12',
                'status' => 'active',
            ],
            [
                'name' => 'سارة الخالد',
                'email' => 'viewer@vision.tech',
                'password' => Hash::make('password123'),
                'role' => 'viewer',
                'avatar' => 'https://i.pravatar.cc/150?img=5',
                'status' => 'active',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
