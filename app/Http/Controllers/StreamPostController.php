<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\StreamPost;
use App\Services\AttachmentService;
use App\Services\StreamPostService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StreamPostController extends Controller
{
    public function __construct(
        private readonly StreamPostService $streamPostService,
        private readonly AttachmentService $attachmentService,
    ) {}

    /**
     * Create a new stream post.
     */
    public function store(Request $request, Classroom $classroom)
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
            'files.*' => ['nullable', 'file', 'max:10240'],
        ]);

        $post = $classroom->streamPosts()->create([
            'author_id' => $request->user()->id,
            'content' => $validated['content'],
            'status' => \App\Enums\PostStatus::Published,
            'published_at' => now(),
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $this->attachmentService->uploadFile($post, $file);
            }
        }

        // Load relationships needed for rendering
        $post->load(['author', 'attachments']);
        
        // Get user membership for the view
        $membership = $classroom->members()->where('user_id', $request->user()->id)->first();

        // For fetch/AJAX requests, return JSON with HTML
        if ($request->wantsJson() || $request->header('HX-Request')) {
            $html = view('components.stream.post-card', [
                'post' => $post,
                'classroom' => $classroom,
                'membership' => $membership
            ])->render();
            
            return response()->json([
                'success' => true,
                'html' => $html,
                'post' => $post
            ]);
        }

        return back()->with('success', 'Pengumuman berhasil diposting!');
    }

    /**
     * Update a stream post.
     */
    public function update(Request $request, Classroom $classroom, StreamPost $post): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $this->streamPostService->update($post, $validated);

        return back()->with('success', 'Pengumuman diperbarui.');
    }

    /**
     * Delete a stream post.
     */
    public function destroy(Classroom $classroom, StreamPost $post): RedirectResponse
    {
        $this->streamPostService->delete($post);

        return back()->with('success', 'Pengumuman dihapus.');
    }

    /**
     * Toggle pin on a post.
     */
    public function togglePin(Classroom $classroom, StreamPost $post): RedirectResponse
    {
        $isPinned = $this->streamPostService->togglePin($post);
        $status = $isPinned ? 'disematkan' : 'batal disematkan';

        return back()->with('success', "Pengumuman {$status}.");
    }
}
