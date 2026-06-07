<?php

namespace App\Models;

use App\Enums\AttachmentType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Attachment extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'attachable_type',
        'attachable_id',
        'topic_id',
        'type',
        'title',
        'url',
        'drive_file_id',
        'mime_type',
        'file_size',
        'storage_path',
        'thumbnail_url',
        'order_index',
    ];

    protected function casts(): array
    {
        return [
            'type' => AttachmentType::class,
            'created_at' => 'datetime',
        ];
    }

    // ─── Relationships ───────────────────────────

    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }

    // ─── Helpers ─────────────────────────────────

    public function isFile(): bool
    {
        return $this->type === AttachmentType::File;
    }

    public function isDrive(): bool
    {
        return $this->type === AttachmentType::Drive;
    }

    public function isLink(): bool
    {
        return $this->type === AttachmentType::Link;
    }

    public function isYoutube(): bool
    {
        return $this->type === AttachmentType::Youtube;
    }

    /**
     * Get human-readable file size.
     */
    public function humanFileSize(): ?string
    {
        if (!$this->file_size) {
            return null;
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 1) . ' ' . $units[$unit];
    }

    /**
     * Get YouTube video ID from URL.
     */
    public function youtubeId(): ?string
    {
        if (!$this->isYoutube()) {
            return null;
        }

        preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]+)/', $this->url, $matches);
        return $matches[1] ?? null;
    }
}
