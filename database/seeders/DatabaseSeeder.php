<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            ApplicationStatusSeeder::class,
        ]);

        $users = [
            ['email' => 'admin@example.com', 'name' => 'Administrateur', 'role' => 'admin'],
            ['email' => 'recruteur@example.com', 'name' => 'Marie Recruteur', 'role' => 'recruteur'],
            ['email' => 'manager@example.com', 'name' => 'Paul Hiring Manager', 'role' => 'manager'],
            ['email' => 'lecteur@example.com', 'name' => 'Luc Lecteur', 'role' => 'lecteur'],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $user->syncRoles([$data['role']]);
        }

        $this->call(DemoSeeder::class);
    }
}
