<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class ApplicationStatus extends BaseModel
{
    protected $fillable = ['name', 'slug', 'color', 'order'];

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'status_id');
    }
}
