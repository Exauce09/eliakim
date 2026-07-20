<?php

namespace App\Policies;

use App\Models\Cv;
use App\Models\User;

class CvPolicy
{
    public function view(User $user, Cv $cv): bool
    {
        return $user->hasAnyRole(['admin', 'recruteur', 'manager', 'lecteur']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recruteur']);
    }

    public function download(User $user, Cv $cv): bool
    {
        return $this->view($user, $cv);
    }
}
