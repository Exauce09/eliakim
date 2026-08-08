<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recruteur', 'manager', 'lecteur']);
    }

    public function view(User $user, Application $application): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recruteur']);
    }

    public function update(User $user, Application $application): bool
    {
        // Notes d'entretien : recruteur + hiring manager
        return $user->hasAnyRole(['admin', 'recruteur', 'manager']);
    }

    public function delete(User $user, Application $application): bool
    {
        return $user->hasRole('admin');
    }

    public function changeStatus(User $user, Application $application): bool
    {
        // Décision finale d'embauche : hiring manager inclus
        return $user->canChangeApplicationStatus();
    }

    public function recalculateMatch(User $user, Application $application): bool
    {
        return $user->hasAnyRole(['admin', 'recruteur', 'manager']);
    }

    public function archive(User $user, Application $application): bool
    {
        return $user->hasAnyRole(['admin', 'recruteur']);
    }
}
