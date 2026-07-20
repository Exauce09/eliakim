<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosting extends BaseModel
{
    protected $fillable = ['title', 'description', 'department', 'location', 'is_open'];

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
}
