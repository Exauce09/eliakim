<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosting extends BaseModel
{
    protected $fillable = [
        'title',
        'description',
        'department',
        'location',
        'required_skills',
        'is_open',
        'hiring_manager_id',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
        ];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function hiringManager(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'hiring_manager_id');
    }
}
