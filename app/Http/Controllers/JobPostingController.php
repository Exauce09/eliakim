<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class JobPostingController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', JobPosting::class);

        $jobPostings = JobPosting::withCount('applications')
            ->when($request->department, fn ($q, $d) => $q->where('department', $d))
            ->when($request->is_open !== null && $request->is_open !== '', fn ($q) => $q->where('is_open', $request->boolean('is_open')))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $departments = JobPosting::whereNotNull('department')->distinct()->pluck('department');

        return Inertia::render('JobPostings/Index', [
            'jobPostings' => $jobPostings,
            'filters' => $request->only(['department', 'is_open']),
            'departments' => $departments,
            'canManage' => $request->user()->canManageApplications(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', JobPosting::class);

        return Inertia::render('JobPostings/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', JobPosting::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'is_open' => 'boolean',
        ]);

        JobPosting::create($validated);

        return redirect()->route('job-postings.index')
            ->with('success', 'Offre créée avec succès.');
    }

    public function edit(JobPosting $jobPosting): Response
    {
        $this->authorize('update', $jobPosting);

        return Inertia::render('JobPostings/Edit', [
            'jobPosting' => $jobPosting,
        ]);
    }

    public function update(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorize('update', $jobPosting);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'is_open' => 'boolean',
        ]);

        $jobPosting->update($validated);

        return redirect()->route('job-postings.index')
            ->with('success', 'Offre mise à jour.');
    }

    public function destroy(JobPosting $jobPosting): RedirectResponse
    {
        $this->authorize('delete', $jobPosting);

        $jobPosting->delete();

        return redirect()->route('job-postings.index')
            ->with('success', 'Offre supprimée.');
    }
}
