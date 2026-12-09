<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id',
        'title',
        'stage_type',
        'schedule_date',
        'start_time',
        'end_time',
        'venue',
        'status',
        'notes',
        'is_published',
    ];

    protected $casts = [
        'schedule_date' => 'date',
        'is_published' => 'boolean',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function getDisplayTitleAttribute(): string
    {
        if (!empty(trim((string) $this->title))) {
            return $this->title;
        }

        return $this->program?->name ?? 'Untitled Event';
    }

    public function getStageLabelAttribute(): string
    {
        return $this->stage_type === 'non_stage' ? 'Non-Stage' : 'Stage';
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'ongoing' => 'bg-primary-subtle text-primary border-primary-subtle',
            'completed' => 'bg-success-subtle text-success border-success-subtle',
            'postponed' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
            'cancelled' => 'bg-danger-subtle text-danger border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary border',
        };
    }
}
