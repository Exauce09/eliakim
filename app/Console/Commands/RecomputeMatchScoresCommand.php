<?php

namespace App\Console\Commands;

use App\Models\Application;
use App\Services\MatchingService;
use Illuminate\Console\Command;

class RecomputeMatchScoresCommand extends Command
{
    protected $signature = 'eliakim:recompute-match-scores
                            {--force : Exécuter sans confirmation}';

    protected $description = 'Recalcule les scores de matching local pour toutes les candidatures';

    public function handle(MatchingService $matching): int
    {
        if (! config('eliakim.matching.enabled', true)) {
            $this->warn('Matching désactivé (eliakim.matching.enabled).');

            return self::FAILURE;
        }

        $count = Application::query()->count();
        $this->info("{$count} candidature(s) à traiter.");

        if (! $this->option('force') && ! $this->confirm('Recalculer les scores ?', true)) {
            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        Application::query()->with(['candidate', 'jobPosting'])->orderBy('id')->chunkById(50, function ($apps) use ($matching, $bar) {
            foreach ($apps as $application) {
                $matching->applyToApplication($application);
                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine();
        $this->info('Scores recalculés.');

        return self::SUCCESS;
    }
}
