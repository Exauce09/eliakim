<?php

namespace App\Http\Controllers;

use App\Models\Application;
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

        // Honeypot anti-bot : les bots remplissent souvent ce champ caché
        if (filled($request->input('website'))) {
            return redirect()
                ->route('public.jobs.apply.success', ['jobPosting' => $jobPosting])
                ->with('success', 'Votre candidature a bien été envoyée.');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'skills' => 'nullable|string|max:2000',
            'cover_letter' => 'nullable|string|max:10000',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'consent' => 'accepted',
            'website' => 'nullable|max:0',
        ]);

        unset($validated['website']);
        $validated['consent_at'] = now();

        $application = $this->applicationService->submitApplication(
            $jobPosting,
            $validated,
            $request->file('cv'),
        );

        return redirect()
            ->route('public.jobs.apply.success', [
                'jobPosting' => $jobPosting,
                'token' => $application->tracking_token,
            ])
            ->with('success', 'Votre candidature a bien été envoyée.')
            ->with('tracking_token', $application->tracking_token)
            ->with('tracking_code', $application->tracking_code);
    }

    public function applySuccess(Request $request, JobPosting $jobPosting): Response
    {
        abort_unless($jobPosting->is_open, 404);

        $trackingToken = $request->query('token') ?: session('tracking_token');
        $trackingCode = session('tracking_code');

        if ($trackingToken && ! $trackingCode) {
            $trackingCode = Application::query()
                ->where('tracking_token', $trackingToken)
                ->value('tracking_code');
        }

        return Inertia::render('Public/Jobs/ApplySuccess', [
            'job' => $jobPosting->only(['id', 'title', 'department', 'location']),
            'trackingToken' => $trackingToken,
            'trackingCode' => $trackingCode,
        ]);
    }

    public function trackForm(): Response
    {
        return Inertia::render('Public/TrackLookup');
    }

    public function trackLookup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|min:6|max:64',
        ]);

        $normalized = ApplicationService::normalizeTrackingCode($validated['code']);

        $application = Application::query()
            ->where(function ($q) use ($normalized, $validated) {
                $q->where('tracking_code', $normalized)
                    ->orWhere('tracking_token', $validated['code']);
            })
            ->first();

        if (! $application) {
            return back()
                ->withInput()
                ->withErrors(['code' => 'Code introuvable. Vérifiez le code reçu après votre candidature.']);
        }

        return redirect()->route('public.track', $application->tracking_token);
    }

    public function trackApplication(string $token): Response
    {
        $application = Application::query()
            ->with(['candidate', 'jobPosting', 'status', 'statusHistories.toStatus'])
            ->where('tracking_token', $token)
            ->firstOrFail();

        return Inertia::render('Public/Track', [
            'application' => [
                'id' => $application->id,
                'applied_at' => $application->applied_at,
                'start_date' => $application->start_date?->toDateString(),
                'cover_letter' => $application->cover_letter,
                'tracking_code' => $application->tracking_code,
                'candidate' => $application->candidate?->only(['first_name', 'last_name']),
                'job' => $application->jobPosting?->only(['id', 'title', 'department', 'location']),
                'status' => $application->status?->only(['name', 'slug', 'color']),
                'history' => $application->statusHistories->map(fn ($h) => [
                    'to' => $h->toStatus?->name,
                    'at' => $h->created_at,
                    'comment' => $h->comment,
                ]),
            ],
            'token' => $token,
        ]);
    }

    public function privacy(): Response
    {
        return Inertia::render('Public/Privacy', [
            'retentionMonths' => config('eliakim.cv_retention_months', 24),
        ]);
    }
}
