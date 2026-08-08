<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationStatus;
use App\Models\Candidate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function index(): Response
    {
        $scored = Application::query()->whereNotNull('match_score')->count();
        $cvParsed = Application::query()
            ->whereNotNull('match_details')
            ->where('match_details->cv_parsed', true)
            ->count();
        $cvNotParsed = Application::query()
            ->whereNotNull('match_details')
            ->where(function ($q) {
                $q->where('match_details->cv_parsed', false)
                    ->orWhereNull('match_details->cv_parsed');
            })
            ->count();

        return Inertia::render('Admin/Settings', [
            'statuses' => ApplicationStatus::orderBy('order')->get(),
            'retentionMonths' => config('eliakim.cv_retention_months', 24),
            'expiredCandidates' => Candidate::retentionExpired()->count(),
            'roles' => [
                ['slug' => 'admin', 'label' => 'Admin (personne qui recrute)', 'desc' => 'Vue globale, users, paramètres, conformité RGPD'],
                ['slug' => 'recruteur', 'label' => 'RH', 'desc' => 'Pipeline, sourcing, saisie candidatures, archives, offres'],
                ['slug' => 'manager', 'label' => 'Manager', 'desc' => 'Mes recrutements, fiches de poste, feedback, décisions'],
                ['slug' => 'lecteur', 'label' => 'Lecteur', 'desc' => 'Consultation seule (pas un acteur métier)'],
            ],
            'aiEnabled' => (bool) config('eliakim.matching.enabled', true),
            'aiNote' => 'Matching local actif : compétences, lettre + lecture du CV (PDF/DOCX), sans API externe. Aide à la priorisation — la décision reste humaine.',
            'matchingStats' => [
                'scored' => $scored,
                'cv_parsed' => $cvParsed,
                'cv_not_parsed' => $cvNotParsed,
                'cv_parsed_pct' => $scored > 0 ? (int) round(($cvParsed / $scored) * 100) : null,
            ],
        ]);
    }

    public function purgeExpired(Request $request): RedirectResponse
    {
        Artisan::call('eliakim:purge-expired', ['--force' => true]);

        return back()->with('success', 'Purge RGPD exécutée : '.trim(Artisan::output()));
    }
}
