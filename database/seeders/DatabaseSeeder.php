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

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Administrateur', 'password' => Hash::make('password')]
        );
        $admin->assignRole('admin');

        $recruteur = User::firstOrCreate(
            ['email' => 'recruteur@example.com'],
            ['name' => 'Marie Recruteur', 'password' => Hash::make('password')]
        );
        $recruteur->assignRole('recruteur');

        $manager = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            ['name' => 'Paul Manager', 'password' => Hash::make('password')]
        );
        $manager->assignRole('manager');

        $lecteur = User::firstOrCreate(
            ['email' => 'lecteur@example.com'],
            ['name' => 'Luc Lecteur', 'password' => Hash::make('password')]
        );
        $lecteur->assignRole('lecteur');

        $this->call(DemoSeeder::class);
    }
}
