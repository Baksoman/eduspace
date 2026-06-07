<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Material extends Model
{
    use HasUuids;

    protected $fillable = [
        'class_id',
        'topic_id',
        'uploaded_by',
        'title',
        'file_name',
        'file_path',
        'mime_type',
        'file_size',
        'storage_disk',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ─── Relationships ───────────────────────────

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // ─── Accessors ───────────────────────────────

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->storage_disk)->url($this->file_path);
    }

    public function getDownloadUrlAttribute(): string
    {
        return route('materials.download', $this);
    }

    public function getPreviewUrlAttribute(): string
    {
        return route('materials.preview', $this);
    }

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

    // ─── Helpers ─────────────────────────────────

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'image/');
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function isDocument(): bool
    {
        $docTypes = [
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        ];
        
        return in_array($this->mime_type, $docTypes);
    }

    public function isVideo(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'video/');
    }

    public function isAudio(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'audio/');
    }

    public function isArchive(): bool
    {
        $archiveTypes = ['application/zip', 'application/x-rar-compressed', 'application/x-7z-compressed'];
        return in_array($this->mime_type, $archiveTypes);
    }

    public function isText(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'text/') ||
               in_array($this->mime_type, ['application/json', 'application/javascript', 'application/xml']);
    }

    public function getFileIcon(): string
    {
        if ($this->isImage()) return 'image';
        if ($this->isPdf()) return 'picture_as_pdf';
        if ($this->isDocument()) {
            if (str_contains($this->mime_type, 'word')) return 'description';
            if (str_contains($this->mime_type, 'sheet') || str_contains($this->mime_type, 'excel')) return 'table_chart';
            if (str_contains($this->mime_type, 'presentation') || str_contains($this->mime_type, 'powerpoint')) return 'slideshow';
        }
        if ($this->isArchive()) return 'folder_zip';
        if ($this->isVideo()) return 'video_file';
        if ($this->isAudio()) return 'audio_file';
        if ($this->isText()) return 'code';
        
        return 'description';
    }
}
