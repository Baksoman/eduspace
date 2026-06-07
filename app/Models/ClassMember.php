<?php

namespace App\Models;

use App\Enums\ClassMemberRole;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassMember extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'class_id',
        'user_id',
        'role',
        'is_muted',
        'joined_at',
    ];

    protected function casts(): array
    {
        return [
            'role' => ClassMemberRole::class,
            'is_muted' => 'boolean',
            'joined_at' => 'datetime',
        ];
    }

    // ─── Relationships ───────────────────────────

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─── Helpers ─────────────────────────────────

    public function isTeacher(): bool
    {
        return $this->role === ClassMemberRole::Teacher;
    }

    public function isCoTeacher(): bool
    {
        return $this->role === ClassMemberRole::CoTeacher;
    }

    public function isStudent(): bool
    {
        return $this->role === ClassMemberRole::Student;
    }

    public function isTeacherOrCoTeacher(): bool
    {
        return $this->role->isTeacherOrCoTeacher();
    }
}
