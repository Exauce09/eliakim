<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends BaseModel
{
    protected $fillable = [
        'candidate_id',
        'job_posting_id',
        'status_id',
        'assigned_to',
        'applied_at',
        'cover_letter',
        'tracking_token',
        'tracking_code',
        'match_score',
        'match_details',
        'start_date',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'applied_at' => 'datetime',
            'archived_at' => 'datetime',
            'start_date' => 'date',
            'match_score' => 'integer',
            'match_details' => 'array',
        ];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(ApplicationStatus::class, 'status_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ApplicationNote::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['status_id'] ?? null, fn ($q, $v) => $q->where('status_id', $v))
            ->when($filters['job_posting_id'] ?? null, fn ($q, $v) => $q->where('job_posting_id', $v))
            ->when($filters['assigned_to'] ?? null, fn ($q, $v) => $q->where('assigned_to', $v))
            ->when(($filters['archived'] ?? '') === '1', fn ($q) => $q->archived())
            ->when(($filters['archived'] ?? '') === '0', fn ($q) => $q->active())
            ->when($filters['date_from'] ?? null, fn ($q, $v) => $q->whereDate('applied_at', '>=', $v))
            ->when($filters['date_to'] ?? null, fn ($q, $v) => $q->whereDate('applied_at', '<=', $v));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->whereHas('candidate', function (Builder $q) use ($term) {
            $q->where('first_name', 'like', "%{$term}%")
                ->orWhere('last_name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('skills', 'like', "%{$term}%");
        });
    }

    public function scopeSort(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'name' => $query->join('candidates', 'applications.candidate_id', '=', 'candidates.id')
                ->orderBy('candidates.last_name')
                ->orderBy('candidates.first_name')
                ->select('applications.*'),
            'status' => $query->join('application_statuses', 'applications.status_id', '=', 'application_statuses.id')
                ->orderBy('application_statuses.order')
                ->select('applications.*'),
            'match_score' => $query->orderByDesc('match_score')->orderByDesc('applied_at'),
            'applied_at' => $query->orderByDesc('applied_at'),
            default => $query->orderByDesc('applied_at'),
        };
    }
}
