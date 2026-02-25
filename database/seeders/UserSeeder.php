<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $guruRole = Role::where('name', 'guru')->first();

        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
            ],
            [
                'name' => 'Guru BK',
                'email' => 'guru@example.com',
                'password' => Hash::make('password'),
                'role_id' => $guruRole->id,
            ],
            [
                'name' => 'Ahmad Hidayat',
                'email' => 'ahmad@example.com',
                'password' => Hash::make('password'),
                'role_id' => $guruRole->id,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
