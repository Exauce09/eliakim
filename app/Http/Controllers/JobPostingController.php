<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\User;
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
            'canManage' => $request->user()->canManageJobs(),
        ]);
    }

    public function create(Request $request): Response
    {
        $this->authorize('create', JobPosting::class);

        return Inertia::render('JobPostings/Create', [
            'managers' => $this->managers(),
            'isHiringManager' => $request->user()->hasRole('manager') && ! $request->user()->hasAnyRole(['admin', 'recruteur']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', JobPosting::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'required_skills' => 'required|string|min:3|max:2000',
            'is_open' => 'boolean',
            'hiring_manager_id' => 'nullable|exists:users,id',
        ]);

        if ($request->user()->hasRole('manager') && ! $request->user()->hasAnyRole(['admin', 'recruteur'])) {
            $validated['hiring_manager_id'] = $request->user()->id;
        }

        JobPosting::create($validated);

        return redirect()->route('job-postings.index')
            ->with('success', 'Offre créée avec succès.');
    }

    public function edit(Request $request, JobPosting $jobPosting): Response
    {
        $this->authorize('update', $jobPosting);

        return Inertia::render('JobPostings/Edit', [
            'jobPosting' => $jobPosting,
            'managers' => $this->managers(),
            'isHiringManager' => $request->user()->hasRole('manager') && ! $request->user()->hasAnyRole(['admin', 'recruteur']),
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
            'required_skills' => 'required|string|min:3|max:2000',
            'is_open' => 'boolean',
            'hiring_manager_id' => 'nullable|exists:users,id',
        ]);

        if ($request->user()->hasRole('manager') && ! $request->user()->hasAnyRole(['admin', 'recruteur'])) {
            unset($validated['hiring_manager_id']);
        }

        $jobPosting->update($validated);

        return redirect()->route('job-postings.index')
            ->with('success', 'Offre mise à jour.');
    }

    /** @return \Illuminate\Support\Collection<int, User> */
    private function managers()
    {
        return User::role('manager')->orderBy('name')->get(['id', 'name']);
    }

    public function destroy(JobPosting $jobPosting): RedirectResponse
    {
        $this->authorize('delete', $jobPosting);

        $jobPosting->delete();

        return redirect()->route('job-postings.index')
            ->with('success', 'Offre supprimée.');
    }
}
