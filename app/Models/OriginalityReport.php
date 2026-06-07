<?php

namespace App\Models;

use App\Enums\OriginalityStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OriginalityReport extends Model
{
    use HasUuids;

    protected $fillable = [
        'submission_id',
        'status',
        'similarity_percentage',
        'web_matches',
        'peer_matches',
        'report_url',
        'checked_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OriginalityStatus::class,
            'similarity_percentage' => 'decimal:2',
            'web_matches' => 'array',
            'peer_matches' => 'array',
            'checked_at' => 'datetime',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    // ─── Helpers ─────────────────────────────────

    public function isCompleted(): bool
    {
        return $this->status === OriginalityStatus::Completed;
    }

    public function isPending(): bool
    {
        return $this->status === OriginalityStatus::Pending;
    }

    /**
     * Get severity level based on similarity percentage.
     */
    public function severityLevel(): string
    {
        if ($this->similarity_percentage === null) {
            return 'unknown';
        }

        return match (true) {
            $this->similarity_percentage <= 15 => 'low',
            $this->similarity_percentage <= 40 => 'medium',
            default => 'high',
        };
    }
}
