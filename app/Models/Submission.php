<?php

namespace App\Models;

use App\Enums\SubmissionStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Submission extends Model
{
    use HasUuids;

    protected $fillable = [
        'classwork_id',
        'student_id',
        'status',
        'is_late',
        'turned_in_at',
        'unsubmitted_at',
        'returned_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => SubmissionStatus::class,
            'is_late' => 'boolean',
            'turned_in_at' => 'datetime',
            'unsubmitted_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    // ─── Relationships ───────────────────────────

    public function classwork(): BelongsTo
    {
        return $this->belongsTo(Classwork::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable')->orderBy('order_index');
    }

    public function grade(): HasOne
    {
        return $this->hasOne(Grade::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(SubmissionAnswer::class);
    }

    public function originalityReport(): HasOne
    {
        return $this->hasOne(OriginalityReport::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function privateComments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable')
            ->where('is_private', true)
            ->whereNull('parent_id')
            ->orderBy('created_at');
    }

    // ─── Helpers ─────────────────────────────────

    public function isAssigned(): bool
    {
        return $this->status === SubmissionStatus::Assigned;
    }

    public function isTurnedIn(): bool
    {
        return $this->status === SubmissionStatus::TurnedIn;
    }

    public function isReturned(): bool
    {
        return $this->status === SubmissionStatus::Returned;
    }

    public function isMissing(): bool
    {
        return $this->status === SubmissionStatus::Missing;
    }

    public function isGraded(): bool
    {
        return $this->grade !== null && $this->grade->points !== null;
    }
}
