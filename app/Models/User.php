<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_url',
        'google_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ─── Relationships ───────────────────────────

    public function ownedClasses(): HasMany
    {
        return $this->hasMany(Classroom::class, 'owner_id');
    }

    public function classMemberships(): HasMany
    {
        return $this->hasMany(ClassMember::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'student_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'author_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function notificationSettings(): HasMany
    {
        return $this->hasMany(NotificationSetting::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class, 'grader_id');
    }

    /**
     * Get all classrooms where user is a member (via class_members pivot table).
     */
    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'class_members', 'user_id', 'class_id')
                    ->withPivot('role');
    }

    // ─── Helpers ─────────────────────────────────

    /**
     * Get all classes where user is teacher or co_teacher.
     */
    public function teachingClasses()
    {
        return Classroom::whereHas('members', function ($q) {
            $q->where('user_id', $this->id)
              ->whereIn('role', ['teacher', 'co_teacher']);
        });
    }

    /**
     * Get all classes where user is a student.
     */
    public function enrolledClasses()
    {
        return Classroom::whereHas('members', function ($q) {
            $q->where('user_id', $this->id)
              ->where('role', 'student');
        });
    }

    /**
     * Get all classes user belongs to (any role).
     */
    public function allClasses()
    {
        return Classroom::whereHas('members', function ($q) {
            $q->where('user_id', $this->id);
        });
    }

    /**
     * Check if user is a member of a class.
     */
    public function isMemberOf(string $classId): bool
    {
        return $this->classMemberships()
            ->where('class_id', $classId)
            ->exists();
    }

    /**
     * Get user's role in a specific class.
     */
    public function roleIn(string $classId): ?string
    {
        return $this->classMemberships()
            ->where('class_id', $classId)
            ->value('role');
    }

    /**
     * Get initials for avatar fallback.
     */
    public function initials(): string
    {
        $words = explode(' ', $this->name);
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }
        return $initials;
    }

    /**
     * Get unread notifications count (cached per request).
     */
    public function unreadNotificationsCount(): int
    {
        return once(fn () => $this->notifications()->whereNull('read_at')->count());
    }
}
