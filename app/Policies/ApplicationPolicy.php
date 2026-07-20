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
        return $user->hasAnyRole(['admin', 'recruteur']);
    }

    public function delete(User $user, Application $application): bool
    {
        return $user->hasRole('admin');
    }

    public function changeStatus(User $user, Application $application): bool
    {
        if ($user->hasAnyRole(['admin', 'recruteur'])) {
            return true;
        }

        return $user->hasRole('manager');
    }

    public function archive(User $user, Application $application): bool
    {
        return $user->hasAnyRole(['admin', 'recruteur']);
    }
}
