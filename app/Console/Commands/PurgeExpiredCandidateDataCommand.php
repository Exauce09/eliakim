<?php

namespace App\Console\Commands;

use App\Models\Candidate;
use App\Models\Cv;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PurgeExpiredCandidateDataCommand extends Command
{
    protected $signature = 'eliakim:purge-expired
                            {--dry-run : Afficher sans supprimer}
                            {--force : Exécuter sans confirmation}';

    protected $description = 'Supprime les CV et archive les candidats dont la durée de conservation RGPD est dépassée';

    public function handle(): int
    {
        $expired = Candidate::query()
            ->whereNotNull('retention_until')
            ->where('retention_until', '<', now())
            ->with('cvs')
            ->get();

        if ($expired->isEmpty()) {
            $this->info('Aucun candidat expiré.');

            return self::SUCCESS;
        }

        $this->info($expired->count().' candidat(s) concerné(s).');

        if ($this->option('dry-run')) {
            foreach ($expired as $candidate) {
                $this->line("- {$candidate->email} (jusqu'au {$candidate->retention_until?->toDateString()}, {$candidate->cvs->count()} CV)");
            }

            return self::SUCCESS;
        }

        if (! $this->option('force') && ! $this->confirm('Supprimer les CV et archiver ces candidats ?', false)) {
            $this->info('Annulé.');

            return self::SUCCESS;
        }

        $deletedCvs = 0;

        foreach ($expired as $candidate) {
            foreach ($candidate->cvs as $cv) {
                if ($cv->stored_path && Storage::disk('local')->exists($cv->stored_path)) {
                    Storage::disk('local')->delete($cv->stored_path);
                }
                $cv->delete();
                $deletedCvs++;
            }

            $candidate->update([
                'is_archived' => true,
                'phone' => null,
                'skills' => null,
            ]);
        }

        $this->components->info("CV supprimés : {$deletedCvs}. Candidats archivés : {$expired->count()}.");

        return self::SUCCESS;
    }
}
