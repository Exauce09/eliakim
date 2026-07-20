<?php

namespace Database\Seeders;

use App\Models\ApplicationStatus;
use Illuminate\Database\Seeder;

class ApplicationStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Reçue', 'slug' => 'recue', 'color' => '#3B82F6', 'order' => 1],
            ['name' => 'Présélection', 'slug' => 'preselection', 'color' => '#8B5CF6', 'order' => 2],
            ['name' => 'Entretien', 'slug' => 'entretien', 'color' => '#F59E0B', 'order' => 3],
            ['name' => 'Offre', 'slug' => 'offre', 'color' => '#10B981', 'order' => 4],
            ['name' => 'Embauché', 'slug' => 'embauche', 'color' => '#059669', 'order' => 5],
            ['name' => 'Refusé', 'slug' => 'refuse', 'color' => '#EF4444', 'order' => 6],
        ];

        foreach ($statuses as $status) {
            ApplicationStatus::updateOrCreate(['slug' => $status['slug']], $status);
        }
    }
}
