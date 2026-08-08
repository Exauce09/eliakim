<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationStatus;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HiringManagerController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless(
            $request->user()->hasAnyRole(['admin', 'manager', 'recruteur']),
            403
        );

        $user = $request->user();

        $jobsQuery = JobPosting::query()
            ->withCount(['applications as pending_decisions_count' => function ($q) {
                $q->active()->whereHas('status', fn ($s) => $s->whereIn('slug', ['preselection', 'entretien', 'offre']));
            }])
            ->withCount(['applications as total_applications_count' => fn ($q) => $q->active()]);

        if ($user->hasRole('manager') && ! $user->hasAnyRole(['admin', 'recruteur'])) {
            $jobsQuery->where(function ($q) use ($user) {
                $q->where('hiring_manager_id', $user->id)
                    ->orWhereNull('hiring_manager_id');
            });
        }

        $jobs = $jobsQuery->where('is_open', true)->orderByDesc('created_at')->get();

        $awaiting = Application::query()
            ->with(['candidate:id,first_name,last_name,email', 'jobPosting:id,title', 'status:id,name,slug,color'])
            ->active()
            ->whereHas('status', fn ($s) => $s->whereIn('slug', ['preselection', 'entretien', 'offre']))
            ->when(
                $user->hasRole('manager') && ! $user->hasAnyRole(['admin', 'recruteur']),
                fn ($q) => $q->whereHas('jobPosting', fn ($j) => $j->where('hiring_manager_id', $user->id)->orWhereNull('hiring_manager_id'))
            )
            ->orderByDesc('match_score')
            ->orderByDesc('applied_at')
            ->limit(20)
            ->get()
            ->map(fn ($app) => [
                'id' => $app->id,
                'candidate' => $app->candidate?->only(['first_name', 'last_name', 'email']),
                'job' => $app->jobPosting?->only(['id', 'title']),
                'status' => $app->status?->only(['name', 'slug', 'color']),
                'applied_at' => $app->applied_at,
                'match_score' => $app->match_score,
                'match_details' => $app->match_details,
            ]);

        return Inertia::render('Manager/Index', [
            'jobs' => $jobs,
            'awaitingDecisions' => $awaiting,
            'statuses' => ApplicationStatus::orderBy('order')->get(['id', 'name', 'slug', 'color']),
        ]);
    }
}
