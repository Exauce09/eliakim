<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CandidateController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Candidate::class);

        $candidates = Candidate::withCount('applications')
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->active()
            ->orderBy('last_name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Candidates/Index', [
            'candidates' => $candidates,
            'filters' => $request->only('search'),
            'canManage' => $request->user()->canManageApplications(),
        ]);
    }

    public function show(Candidate $candidate): Response
    {
        $this->authorize('view', $candidate);

        $candidate->load(['cvs', 'applications.jobPosting', 'applications.status']);

        return Inertia::render('Candidates/Show', [
            'candidate' => $candidate,
            'canManage' => request()->user()->canManageApplications(),
        ]);
    }

    public function update(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorize('update', $candidate);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'skills' => 'nullable|string',
        ]);

        $candidate->update($validated);

        return back()->with('success', 'Candidat mis à jour.');
    }
}
