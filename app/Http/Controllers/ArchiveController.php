<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Services\ArchiveService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ArchiveController extends Controller
{
    public function __construct(private ArchiveService $archiveService) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Application::class);

        $applications = Application::with(['candidate', 'jobPosting', 'status', 'assignee'])
            ->archived()
            ->search($request->search)
            ->orderByDesc('archived_at')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Archives/Index', [
            'applications' => $applications,
            'filters' => $request->only('search'),
            'canManage' => $request->user()->canManageApplications(),
        ]);
    }

    public function restore(Application $application): RedirectResponse
    {
        $this->authorize('archive', $application);

        $this->archiveService->restoreApplication($application);

        return redirect()->route('archives.index')
            ->with('success', 'Candidature restaurée.');
    }
}
