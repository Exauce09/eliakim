<?php

namespace App\Policies;

use App\Models\Candidate;
use App\Models\User;

class CandidatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recruteur', 'manager', 'lecteur']);
    }

    public function view(User $user, Candidate $candidate): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recruteur']);
    }

    public function update(User $user, Candidate $candidate): bool
    {
        return $user->hasAnyRole(['admin', 'recruteur']);
    }

    public function delete(User $user, Candidate $candidate): bool
    {
        return $user->hasRole('admin');
    }
}
