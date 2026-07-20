<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationStatus;
use App\Models\Cv;
use App\Models\JobPosting;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', Application::class);

        $statusCounts = ApplicationStatus::withCount(['applications' => fn ($q) => $q->active()])
            ->orderBy('order')
            ->get()
            ->map(fn ($s) => ['name' => $s->name, 'count' => $s->applications_count, 'color' => $s->color]);

        $monthlyTrend = collect(range(5, 0))->map(function ($i) {
            $date = now()->subMonths($i);

            return [
                'month' => $date->format('Y-m'),
                'label' => $date->translatedFormat('M Y'),
                'count' => Application::active()
                    ->whereYear('applied_at', $date->year)
                    ->whereMonth('applied_at', $date->month)
                    ->count(),
            ];
        });

        $topJobs = JobPosting::withCount(['applications' => fn ($q) => $q->active()])
            ->orderByDesc('applications_count')
            ->limit(5)
            ->get()
            ->map(fn ($j) => ['title' => $j->title, 'count' => $j->applications_count]);

        $entretienStatus = ApplicationStatus::where('slug', 'entretien')->first();
        $embaucheStatus = ApplicationStatus::where('slug', 'embauche')->first();

        $entretienCount = $entretienStatus
            ? Application::active()->where('status_id', $entretienStatus->id)->count()
            : 0;
        $embaucheCount = $embaucheStatus
            ? Application::where('status_id', $embaucheStatus->id)
                ->where('applied_at', '>=', now()->startOfMonth())
                ->count()
            : 0;

        $conversionRate = $entretienCount > 0
            ? round(($embaucheCount / $entretienCount) * 100, 1)
            : 0;

        return Inertia::render('Dashboard', [
            'kpis' => [
                'active' => Application::active()->count(),
                'pending' => Application::active()
                    ->whereHas('status', fn ($q) => $q->whereIn('slug', ['recue', 'preselection']))
                    ->count(),
                'hired_this_month' => $embaucheCount,
                'archived_cvs' => Cv::where('is_archived', true)->count(),
            ],
            'statusCounts' => $statusCounts,
            'monthlyTrend' => $monthlyTrend,
            'topJobs' => $topJobs,
            'conversionRate' => $conversionRate,
        ]);
    }
}
