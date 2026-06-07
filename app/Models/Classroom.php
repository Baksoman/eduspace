<?php

namespace App\Models;

use App\Enums\StreamPermission;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classroom extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = 'classes';

    protected $fillable = [
        'owner_id',
        'name',
        'section',
        'subject',
        'room',
        'class_code',
        'class_code_enabled',
        'header_image_url',
        'header_theme',
        'stream_permission',
        'meet_link',
        'google_drive_folder_id',
        'google_calendar_id',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'class_code_enabled' => 'boolean',
            'stream_permission' => StreamPermission::class,
            'archived_at' => 'datetime',
        ];
    }

    // ─── Relationships ───────────────────────────

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function members(): HasMany
    {
        return $this->hasMany(ClassMember::class, 'class_id');
    }

    public function teachers(): HasMany
    {
        return $this->members()->whereIn('role', ['teacher', 'co_teacher']);
    }

    public function students(): HasMany
    {
        return $this->members()->where('role', 'student');
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class, 'class_id')->orderBy('order_index');
    }

    public function streamPosts(): HasMany
    {
        return $this->hasMany(StreamPost::class, 'class_id');
    }

    public function classworks(): HasMany
    {
        return $this->hasMany(Classwork::class, 'class_id');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class, 'class_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'class_id');
    }

    // ─── Scopes ──────────────────────────────────

    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

    // ─── Helpers ─────────────────────────────────

    public function isOwner(User $user): bool
    {
        return $this->owner_id === $user->id;
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    public function getMemberRole(User $user): ?string
    {
        return $this->members()->where('user_id', $user->id)->value('role');
    }

    public function isTeacherOrCoTeacher(User $user): bool
    {
        return $this->members()
            ->where('user_id', $user->id)
            ->whereIn('role', ['teacher', 'co_teacher'])
            ->exists();
    }

    public function isStudentMember(User $user): bool
    {
        return $this->members()
            ->where('user_id', $user->id)
            ->where('role', 'student')
            ->exists();
    }

    /**
     * Available header themes.
     */
    public static function themes(): array
    {
        return [
            'default' => ['from' => '#4f46e5', 'to' => '#7c3aed'],
            'blueberry' => ['from' => '#1d4ed8', 'to' => '#3b82f6'],
            'spearmint' => ['from' => '#059669', 'to' => '#34d399'],
            'slate' => ['from' => '#475569', 'to' => '#94a3b8'],
            'sunset' => ['from' => '#dc2626', 'to' => '#f97316'],
            'lavender' => ['from' => '#7c3aed', 'to' => '#a78bfa'],
            'ocean' => ['from' => '#0891b2', 'to' => '#22d3ee'],
            'rose' => ['from' => '#e11d48', 'to' => '#fb7185'],
        ];
    }

    public function themeColors(): array
    {
        return self::themes()[$this->header_theme ?? 'default'] ?? self::themes()['default'];
    }

    public function headerThemeGradient(): string
    {
        $colors = $this->themeColors();
        return "linear-gradient(135deg, {$colors['from']}, {$colors['to']})";
    }
}
