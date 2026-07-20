<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationStatusHistory extends BaseModel
{
    protected $fillable = [
        'application_id',
        'from_status_id',
        'to_status_id',
        'changed_by',
        'comment',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function fromStatus(): BelongsTo
    {
        return $this->belongsTo(ApplicationStatus::class, 'from_status_id');
    }

    public function toStatus(): BelongsTo
    {
        return $this->belongsTo(ApplicationStatus::class, 'to_status_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
