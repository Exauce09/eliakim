<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class InstallDemoCommand extends Command
{
    protected $signature = 'demo:install {--force : Exécuter sans confirmation}';

    protected $description = 'Réinitialise la base et charge les données de démonstration complètes';

    public function handle(): int
    {
        if (! $this->option('force') && ! $this->confirm('Cela effacera toutes les données. Continuer ?', false)) {
            $this->info('Annulé.');

            return self::SUCCESS;
        }

        $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);

        $this->newLine();
        $this->components->info('Démo ELIAKIM installée avec succès.');
        $this->table(
            ['Section', 'URL / Accès'],
            [
                ['Site public', url('/')],
                ['Connexion RH', url('/login')],
                ['Tableau de bord', url('/dashboard')],
                ['Admin', 'admin@example.com / password'],
                ['Recruteur', 'recruteur@example.com / password'],
            ],
        );

        return self::SUCCESS;
    }
}
