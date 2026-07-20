<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cv extends BaseModel
{
    protected $fillable = [
        'candidate_id',
        'original_filename',
        'stored_path',
        'mime_type',
        'file_size',
        'is_archived',
    ];

    protected $appends = ['formatted_size'];

    protected function casts(): array
    {
        return [
            'is_archived' => 'boolean',
        ];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1).' Mo';
        }

        return round($bytes / 1024, 1).' Ko';
    }
}
