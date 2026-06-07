<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grade extends Model
{
    use HasUuids;

    protected $fillable = [
        'submission_id',
        'grader_id',
        'points',
        'feedback',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'decimal:2',
        ];
    }

    // ─── Relationships ───────────────────────────

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function grader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'grader_id');
    }

    public function rubricGrades(): HasMany
    {
        return $this->hasMany(RubricGrade::class);
    }

    // ─── Helpers ─────────────────────────────────

    /**
     * Get percentage score.
     */
    public function percentage(): ?float
    {
        $classwork = $this->submission->classwork;

        if (!$this->points || !$classwork->points || $classwork->points == 0) {
            return null;
        }

        return round(($this->points / $classwork->points) * 100, 1);
    }
}
