<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function assignedApplications(): HasMany
    {
        return $this->hasMany(Application::class, 'assigned_to');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isHiringManager(): bool
    {
        return $this->hasRole('manager');
    }

    /** Recruteur / admin : saisie candidatures, notes, archives. */
    public function canManageApplications(): bool
    {
        return $this->hasAnyRole(['admin', 'recruteur']);
    }

    /** Hiring manager : définir / valider les fiches de poste. */
    public function canManageJobs(): bool
    {
        return $this->hasAnyRole(['admin', 'recruteur', 'manager']);
    }

    /** Feedback d'entretien / notes sur une candidature. */
    public function canAddNotes(): bool
    {
        return $this->hasAnyRole(['admin', 'recruteur', 'manager']);
    }

    public function canChangeApplicationStatus(): bool
    {
        return $this->hasAnyRole(['admin', 'recruteur', 'manager']);
    }

    /** Point d'entrée post-login selon l'acteur. */
    public function homeRouteName(): string
    {
        if ($this->hasRole('manager') && ! $this->hasRole('admin')) {
            return 'manager.index';
        }

        return 'dashboard';
    }
}
