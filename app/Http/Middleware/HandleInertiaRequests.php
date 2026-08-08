<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();

        $roleLabels = [
            'admin' => 'Admin',
            'recruteur' => 'RH',
            'manager' => 'Manager',
            'lecteur' => 'Lecteur',
        ];

        $primaryRole = $user?->getRoleNames()->first();
        $isAdmin = $user?->hasRole('admin') ?? false;
        $isRecruteur = $user?->hasRole('recruteur') ?? false;
        $isManager = $user?->hasRole('manager') ?? false;
        $isLecteur = $user?->hasRole('lecteur') ?? false;

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'roles' => $user->getRoleNames(),
                    'primary_role' => $primaryRole,
                    'role_label' => $roleLabels[$primaryRole] ?? $primaryRole,
                    'is_admin' => $isAdmin,
                    'is_recruteur' => $isRecruteur,
                    'is_manager' => $isManager,
                    'is_lecteur' => $isLecteur,
                    'can_manage' => $user->canManageApplications(),
                    'can_manage_jobs' => $user->canManageJobs(),
                    'can_add_notes' => $user->canAddNotes(),
                    'can_change_status' => $user->canChangeApplicationStatus(),
                    'is_readonly' => $isLecteur,
                    'home_route' => $user->homeRouteName(),
                    'nav' => [
                        'dashboard' => $isAdmin || $isRecruteur || $isLecteur,
                        'pipeline' => $isAdmin || $isRecruteur || $isLecteur,
                        'applications' => $isAdmin || $isRecruteur || $isManager || $isLecteur,
                        'job_postings' => $isAdmin || $isRecruteur || $isManager || $isLecteur,
                        'manager' => $isAdmin || $isManager,
                        'candidates' => $isAdmin || $isRecruteur || $isManager || $isLecteur,
                        'archives' => $isAdmin || $isRecruteur,
                        'admin' => $isAdmin,
                    ],
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }
}
