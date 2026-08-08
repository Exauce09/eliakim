<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationStatus;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PipelineController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Application::class);

        $statuses = ApplicationStatus::orderBy('order')->get(['id', 'name', 'slug', 'color', 'order']);

        $applications = Application::query()
            ->with(['candidate:id,first_name,last_name,email', 'jobPosting:id,title', 'status:id,name,slug,color'])
            ->active()
            ->orderByDesc('match_score')
            ->orderByDesc('applied_at')
            ->get()
            ->groupBy('status_id');

        $columns = $statuses->map(function ($status) use ($applications) {
            return [
                'id' => $status->id,
                'name' => $status->name,
                'slug' => $status->slug,
                'color' => $status->color,
                'applications' => ($applications[$status->id] ?? collect())->map(fn ($app) => [
                    'id' => $app->id,
                    'candidate' => $app->candidate?->only(['first_name', 'last_name', 'email']),
                    'job' => $app->jobPosting?->only(['id', 'title']),
                    'applied_at' => $app->applied_at,
                    'match_score' => $app->match_score,
                ])->values(),
            ];
        });

        return Inertia::render('Pipeline/Index', [
            'columns' => $columns,
            'canManage' => $request->user()->canManageApplications(),
        ]);
    }
}
