<?php

namespace App\Models;

use App\Enums\AttachmentMode;
use App\Enums\ClassworkType;
use App\Enums\PostStatus;
use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classwork extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'class_id',
        'topic_id',
        'author_id',
        'type',
        'title',
        'description',
        'status',
        'scheduled_at',
        'published_at',
        'due_date',
        'due_time',
        'is_graded',
        'points',
        'attachment_mode',
        'question_type',
        'allow_classmate_view',
        'allow_edit_after_submit',
        'form_url',
        'form_id',
        'originality_report_enabled',
        'student_can_self_check_originality',
        'order_index',
    ];

    protected function casts(): array
    {
        return [
            'type' => ClassworkType::class,
            'status' => PostStatus::class,
            'attachment_mode' => AttachmentMode::class,
            'question_type' => QuestionType::class,
            'is_graded' => 'boolean',
            'points' => 'decimal:2',
            'allow_classmate_view' => 'boolean',
            'allow_edit_after_submit' => 'boolean',
            'originality_report_enabled' => 'boolean',
            'student_can_self_check_originality' => 'boolean',
            'scheduled_at' => 'datetime',
            'published_at' => 'datetime',
            'due_date' => 'date',
        ];
    }

    // ─── Relationships ───────────────────────────

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable')->orderBy('order_index');
    }

    public function rubric(): HasOne
    {
        return $this->hasOne(Rubric::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function questionOptions(): HasMany
    {
        return $this->hasMany(QuestionOption::class)->orderBy('order_index');
    }

    public function targetClasses(): HasMany
    {
        return $this->hasMany(ClassworkTargetClass::class, 'source_classwork_id');
    }

    // ─── Scopes ──────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('status', PostStatus::Published);
    }

    public function scopeOfType($query, ClassworkType $type)
    {
        return $query->where('type', $type);
    }

    // ─── Helpers ─────────────────────────────────

    public function isAssignment(): bool
    {
        return $this->type === ClassworkType::Assignment;
    }

    public function isQuiz(): bool
    {
        return $this->type === ClassworkType::QuizAssignment;
    }

    public function isQuestion(): bool
    {
        return $this->type === ClassworkType::Question;
    }

    public function isMaterial(): bool
    {
        return $this->type === ClassworkType::Material;
    }

    public function isOverdue(): bool
    {
        if (!$this->due_date) {
            return false;
        }

        $dueDateTime = $this->due_date->copy();
        if ($this->due_time) {
            $dueDateTime->setTimeFromTimeString($this->due_time);
        } else {
            $dueDateTime->endOfDay();
        }

        return now()->isAfter($dueDateTime);
    }

    public function dueDateTime(): ?\Carbon\Carbon
    {
        if (!$this->due_date) {
            return null;
        }

        $dt = $this->due_date->copy();
        if ($this->due_time) {
            $dt->setTimeFromTimeString($this->due_time);
        } else {
            $dt->endOfDay();
        }

        return $dt;
    }

    /**
     * Get the submission for a specific student.
     */
    public function submissionFor(User $student): ?Submission
    {
        return $this->submissions()->where('student_id', $student->id)->first();
    }
}
