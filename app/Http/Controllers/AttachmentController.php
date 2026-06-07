<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class AttachmentController extends Controller
{
    /**
     * Get preview data for an attachment.
     */
    public function preview(Attachment $attachment, Request $request)
    {
        if (!$attachment->isFile() || !$attachment->storage_path) {
            return response()->json([
                'type' => 'unsupported',
                'url' => $attachment->url,
                'message' => 'Tipe lampiran ini tidak didukung untuk pratinjau lokal.'
            ]);
        }

        $fullPath = Storage::disk('public')->path($attachment->storage_path);
        
        if (!file_exists($fullPath)) {
            return response()->json(['error' => 'File tidak ditemukan di server.'], 404);
        }

        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        
        // 1. Image
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
            return response()->json([
                'type' => 'image',
                'url' => $attachment->url
            ]);
        }

        // 2. PDF
        if ($extension === 'pdf') {
            return response()->json([
                'type' => 'pdf',
                'url' => $attachment->url
            ]);
        }

        // 3. Word (docx)
        if ($extension === 'docx') {
            return response()->json([
                'type' => 'word',
                'url' => $attachment->url
            ]);
        }

        // 4. Code / Text
        if (in_array($extension, ['txt', 'md', 'html', 'css', 'js', 'json', 'php', 'py', 'java', 'c', 'cpp', 'cs', 'go', 'rb', 'sql', 'xml'])) {
            $content = file_get_contents($fullPath);
            // Limit content size for safety (e.g. 500KB)
            if (strlen($content) > 500000) {
                $content = substr($content, 0, 500000) . "\n\n... (Terpotong karena file terlalu besar)";
            }
            return response()->json([
                'type' => 'code',
                'extension' => $extension,
                'content' => $content
            ]);
        }

        // 5. ZIP
        if ($extension === 'zip') {
            $zip = new ZipArchive();
            if ($zip->open($fullPath) === true) {
                $files = [];
                for ($i = 0; $i < $zip->count(); $i++) {
                    $stat = $zip->statIndex($i);
                    // Filter out __MACOSX and .DS_Store
                    if (!str_contains($stat['name'], '__MACOSX') && !str_ends_with($stat['name'], '.DS_Store')) {
                        $files[] = [
                            'name' => $stat['name'],
                            'size' => $stat['size'],
                            'is_dir' => substr($stat['name'], -1) === '/',
                            'index' => $i
                        ];
                    }
                }
                $zip->close();

                // Sort: folders first, then alphabetically
                usort($files, function($a, $b) {
                    if ($a['is_dir'] === $b['is_dir']) {
                        return strcasecmp($a['name'], $b['name']);
                    }
                    return $a['is_dir'] ? -1 : 1;
                });

                return response()->json([
                    'type' => 'zip',
                    'files' => $files,
                    'attachment_id' => $attachment->id
                ]);
            }
        }

        // Unsupported
        return response()->json([
            'type' => 'unsupported',
            'url' => $attachment->url,
            'extension' => $extension
        ]);
    }

    /**
     * Read file content from ZIP
     */
    public function readZipFile(Attachment $attachment, Request $request)
    {
        $fileIndex = $request->input('index');
        
        if (!$attachment->isFile() || !$attachment->storage_path) {
            return response()->json(['error' => 'Invalid attachment'], 400);
        }

        $fullPath = Storage::disk('public')->path($attachment->storage_path);
        
        if (!file_exists($fullPath)) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $zip = new ZipArchive();
        if ($zip->open($fullPath) === true) {
            $content = $zip->getFromIndex($fileIndex);
            $stat = $zip->statIndex($fileIndex);
            $zip->close();

            if ($content === false) {
                return response()->json(['error' => 'Gagal membaca file'], 500);
            }

            // Detect if file is text-based
            $filename = $stat['name'];
            $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $textExtensions = ['txt', 'md', 'html', 'css', 'js', 'json', 'php', 'py', 'java', 'c', 'cpp', 'cs', 'go', 'rb', 'sql', 'xml', 'log', 'ini', 'yaml', 'yml'];
            
            $isText = in_array($extension, $textExtensions);

            if ($isText && strlen($content) < 500000) {
                return response()->json([
                    'type' => 'text',
                    'content' => $content,
                    'filename' => $filename,
                    'extension' => $extension,
                    'size' => $stat['size']
                ]);
            } else {
                return response()->json([
                    'type' => 'binary',
                    'filename' => $filename,
                    'size' => $stat['size'],
                    'message' => $isText ? 'File terlalu besar untuk ditampilkan' : 'File binary tidak dapat ditampilkan'
                ]);
            }
        }

        return response()->json(['error' => 'Gagal membuka ZIP'], 500);
    }

    /**
     * Delete an attachment.
     */
    public function destroy(Attachment $attachment)
    {
        // Check permission - only attachment owner or teacher can delete
        $user = auth()->user();
        
        // If attachment belongs to a submission, check if user is the student
        if ($attachment->attachable_type === 'App\Models\Submission') {
            $submission = $attachment->attachable;
            if ($submission->student_id !== $user->id) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }

        // Delete file from storage if exists
        if ($attachment->storage_path) {
            Storage::disk('public')->delete($attachment->storage_path);
        }

        $attachment->delete();

        return response()->json([
            'success' => true,
            'message' => 'File berhasil dihapus'
        ]);
    }
}
