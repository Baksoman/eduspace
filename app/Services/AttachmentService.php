<?php

namespace App\Services;

use App\Enums\AttachmentType;
use App\Models\Attachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AttachmentService
{
    /**
     * Attach a link/youtube/drive reference.
     */
    public function attachLink(Model $attachable, array $data): Attachment
    {
        $maxOrder = $attachable->attachments()->max('order_index') ?? -1;

        return $attachable->attachments()->create([
            'type' => $data['type'],
            'title' => $data['title'] ?? null,
            'url' => $data['url'],
            'drive_file_id' => $data['drive_file_id'] ?? null,
            'mime_type' => $data['mime_type'] ?? null,
            'thumbnail_url' => $data['thumbnail_url'] ?? null,
            'order_index' => $maxOrder + 1,
        ]);
    }

    /**
     * Upload and attach a file.
     */
    public function uploadFile(Model $attachable, UploadedFile $file): Attachment
    {
        $path = $file->store('attachments', 'public');
        $maxOrder = $attachable->attachments()->max('order_index') ?? -1;

        return $attachable->attachments()->create([
            'type' => AttachmentType::File,
            'title' => $file->getClientOriginalName(),
            'url' => Storage::disk('public')->url($path),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'storage_path' => $path,
            'order_index' => $maxOrder + 1,
        ]);
    }

    /**
     * Remove an attachment.
     */
    public function detach(Attachment $attachment): void
    {
        // Delete file from storage if it's an uploaded file
        if ($attachment->isFile() && $attachment->storage_path) {
            Storage::disk('public')->delete($attachment->storage_path);
        }

        $attachment->delete();
    }
}
