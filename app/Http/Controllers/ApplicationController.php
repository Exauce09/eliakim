<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationNote;
use App\Models\ApplicationStatus;
use App\Models\JobPosting;
use App\Models\User;
use App\Services\ApplicationService;
use App\Services\ArchiveService;
use App\Services\MatchingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ApplicationController extends Controller
{
    public function __construct(
        private ApplicationService $applicationService,
        private ArchiveService $archiveService,
        private MatchingService $matchingService,
    ) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Application::class);

        $filters = $request->only(['status_id', 'job_posting_id', 'assigned_to', 'archived', 'date_from', 'date_to', 'search', 'sort']);

        if (! isset($filters['archived']) || $filters['archived'] === '') {
            $filters['archived'] = '0';
        }

        $applications = Application::with(['candidate', 'jobPosting', 'status', 'assignee'])
            ->filter($filters)
            ->search($filters['search'] ?? null)
            ->sort($filters['sort'] ?? 'applied_at')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Applications/Index', [
            'applications' => $applications,
            'filters' => $filters,
            'statuses' => ApplicationStatus::orderBy('order')->get(),
            'jobPostings' => JobPosting::orderBy('title')->get(),
            'recruiters' => User::role(['admin', 'recruteur'])->orderBy('name')->get(['id', 'name']),
            'canManage' => $request->user()->canManageApplications(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Application::class);

        return Inertia::render('Applications/Create', [
            'jobPostings' => JobPosting::where('is_open', true)->orderBy('title')->get(),
            'recruiters' => User::role(['admin', 'recruteur'])->orderBy('name')->get(['id', 'name']),
            'statuses' => ApplicationStatus::orderBy('order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Application::class);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'skills' => 'nullable|string',
            'cover_letter' => 'nullable|string|max:10000',
            'job_posting_id' => 'required|exists:job_postings,id',
            'assigned_to' => 'nullable|exists:users,id',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $validated['consent_at'] = now();

        $job = JobPosting::findOrFail($validated['job_posting_id']);
        $assignee = isset($validated['assigned_to'])
            ? User::find($validated['assigned_to'])
            : $request->user();

        $application = $this->applicationService->submitApplication(
            $job,
            $validated,
            $request->file('cv'),
            $request->user(),
            $assignee,
        );

        return redirect()->route('applications.show', $application)
            ->with('success', 'Candidature créée avec succès.');
    }

    public function show(Application $application): Response
    {
        $this->authorize('view', $application);

        $application->load([
            'candidate.cvs',
            'jobPosting',
            'status',
            'assignee',
            'statusHistories.fromStatus',
            'statusHistories.toStatus',
            'statusHistories.changedBy',
            'notes.user',
        ]);

        return Inertia::render('Applications/Show', [
            'application' => $application,
            'statuses' => ApplicationStatus::orderBy('order')->get(),
            'recruiters' => User::role(['admin', 'recruteur'])->orderBy('name')->get(['id', 'name']),
            'canManage' => request()->user()->canManageApplications(),
            'canChangeStatus' => request()->user()->can('changeStatus', $application),
            'canAddNotes' => request()->user()->canAddNotes(),
            'canRecalculateMatch' => request()->user()->can('recalculateMatch', $application),
        ]);
    }

    public function updateStatus(Request $request, Application $application): RedirectResponse
    {
        $this->authorize('changeStatus', $application);

        $validated = $request->validate([
            'status_id' => 'required|exists:application_statuses,id',
            'comment' => 'nullable|string|max:1000',
            'start_date' => 'nullable|date|after_or_equal:today',
        ]);

        $newStatus = ApplicationStatus::findOrFail($validated['status_id']);

        if ($newStatus->slug === 'embauche' && empty($validated['start_date']) && ! $application->start_date) {
            return back()->withErrors([
                'start_date' => 'Indiquez la date de début de travail pour une embauche.',
            ]);
        }

        $this->applicationService->changeStatus(
            $application,
            $newStatus,
            $request->user(),
            $validated['comment'] ?? null,
            $validated['start_date'] ?? null,
        );

        return back()->with('success', 'Statut mis à jour.');
    }

    public function updateStartDate(Request $request, Application $application): RedirectResponse
    {
        $this->authorize('changeStatus', $application);

        $validated = $request->validate([
            'start_date' => 'required|date',
        ]);

        $this->applicationService->updateStartDate($application, $validated['start_date']);

        return back()->with('success', 'Date de début enregistrée.');
    }

    public function storeNote(Request $request, Application $application): RedirectResponse
    {
        $this->authorize('update', $application);

        $validated = $request->validate(['content' => 'required|string|max:5000']);

        ApplicationNote::create([
            'application_id' => $application->id,
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Note ajoutée.');
    }

    public function recalculateMatch(Application $application): RedirectResponse
    {
        $this->authorize('recalculateMatch', $application);

        $this->matchingService->applyToApplication($application);

        return back()->with('success', 'Score de matching recalculé.');
    }

    public function archive(Application $application): RedirectResponse
    {
        $this->authorize('archive', $application);

        $this->archiveService->archiveApplication($application);

        return redirect()->route('applications.index')
            ->with('success', 'Candidature archivée.');
    }
}
