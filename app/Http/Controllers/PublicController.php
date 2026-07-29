<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Services\ApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublicController extends Controller
{
    public function __construct(
        private ApplicationService $applicationService,
    ) {}
    public function index(Request $request): Response
    {
        $query = JobPosting::query()->where('is_open', true);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($department = $request->input('department')) {
            $query->where('department', $department);
        }

        if ($location = $request->input('location')) {
            $query->where('location', $location);
        }

        $openQuery = JobPosting::where('is_open', true);

        return Inertia::render('Public/Home', [
            'jobPostings' => $query->orderByDesc('created_at')
                ->get(['id', 'title', 'description', 'department', 'location', 'created_at']),
            'filters' => $request->only(['search', 'department', 'location']),
            'departments' => (clone $openQuery)->whereNotNull('department')->distinct()->orderBy('department')->pluck('department'),
            'locations' => (clone $openQuery)->whereNotNull('location')->distinct()->orderBy('location')->pluck('location'),
            'stats' => [
                'open_jobs' => JobPosting::where('is_open', true)->count(),
                'departments' => (clone $openQuery)->whereNotNull('department')->distinct('department')->count('department'),
                'locations' => (clone $openQuery)->whereNotNull('location')->distinct('location')->count('location'),
            ],
        ]);
    }

    public function showJob(JobPosting $jobPosting): Response
    {
        abort_unless($jobPosting->is_open, 404);

        $related = JobPosting::query()
            ->where('is_open', true)
            ->where('id', '!=', $jobPosting->id)
            ->when($jobPosting->department, fn ($q) => $q->where('department', $jobPosting->department))
            ->orderByDesc('created_at')
            ->limit(3)
            ->get(['id', 'title', 'department', 'location', 'created_at']);

        return Inertia::render('Public/Jobs/Show', [
            'job' => $jobPosting->only(['id', 'title', 'description', 'department', 'location', 'created_at']),
            'relatedJobs' => $related,
        ]);
    }

    public function applyForm(JobPosting $jobPosting): Response
    {
        abort_unless($jobPosting->is_open, 404);

        return Inertia::render('Public/Jobs/Apply', [
            'job' => $jobPosting->only(['id', 'title', 'department', 'location']),
            'retentionMonths' => config('eliakim.cv_retention_months', 24),
        ]);
    }

    public function storeApplication(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        abort_unless($jobPosting->is_open, 404);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'skills' => 'nullable|string|max:2000',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'consent' => 'accepted',
        ]);

        $validated['consent_at'] = now();

        $this->applicationService->submitApplication(
            $jobPosting,
            $validated,
            $request->file('cv'),
        );

        return redirect()
            ->route('public.jobs.apply.success', $jobPosting)
            ->with('success', 'Votre candidature a bien été envoyée.');
    }

    public function applySuccess(JobPosting $jobPosting): Response
    {
        abort_unless($jobPosting->is_open, 404);

        return Inertia::render('Public/Jobs/ApplySuccess', [
            'job' => $jobPosting->only(['id', 'title', 'department', 'location']),
        ]);
    }

    public function privacy(): Response
    {
        return Inertia::render('Public/Privacy', [
            'retentionMonths' => config('eliakim.cv_retention_months', 24),
        ]);
    }
}
