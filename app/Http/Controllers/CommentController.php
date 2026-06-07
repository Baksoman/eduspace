<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Classroom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a comment (on stream post or submission).
     */
    public function store(Request $request, Classroom $classroom)
    {
        try {
            $validated = $request->validate([
                'commentable_type' => ['required', 'string'],
                'commentable_id' => ['required', 'string'],
                'content' => ['required', 'string', 'max:2000'],
                'is_private' => ['nullable', 'boolean'],
                'parent_id' => ['nullable', 'exists:comments,id'],
            ]);

            $comment = Comment::create([
                'commentable_type' => $validated['commentable_type'],
                'commentable_id' => $validated['commentable_id'],
                'author_id' => $request->user()->id,
                'content' => $validated['content'],
                'is_private' => $validated['is_private'] ?? false,
                'parent_id' => $validated['parent_id'] ?? null,
            ]);

            // Eager load for the component (without nested replies to avoid recursion)
            $comment->load([
                'author', 
                'votes'
            ]);
            $comment->loadCount(['upvotes', 'downvotes', 'replies']);
            
            // Load votes collection for auth user
            if (auth()->check()) {
                $comment->setRelation('votes', $comment->votes()->where('user_id', auth()->id())->get());
            } else {
                $comment->setRelation('votes', collect());
            }

            // Check if this is an HTMX request
            if ($request->header('HX-Request')) {
                // Return the rendered HTML for HTMX to insert
                return response(view('components.comments.thread', [
                    'comment' => $comment,
                    'classroom' => $classroom,
                    'level' => $comment->parent_id ? 1 : 0,
                    'showReplies' => false
                ])->render(), 200)
                    ->header('Content-Type', 'text/html');
            }

            // For regular fetch requests (used in Alpine.js)
            if ($request->wantsJson()) {
                $html = view('components.comments.thread', [
                    'comment' => $comment, 
                    'classroom' => $classroom, 
                    'level' => $comment->parent_id ? 1 : 0,
                    'showReplies' => false
                ])->render();
                
                return response()->json([
                    'success' => true,
                    'comment' => $comment,
                    'html' => $html,
                ]);
            }

            return back()->with('success', 'Komentar ditambahkan.');
        } catch (\Exception $e) {
            \Log::error('Comment store error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            if ($request->header('HX-Request') || $request->wantsJson()) {
                return response()->json([
                    'error' => 'Failed to post comment',
                    'message' => config('app.debug') ? $e->getMessage() : 'An error occurred'
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Gagal menambahkan komentar.']);
        }
    }

    /**
     * Load comments for a specific post/submission
     */
    public function loadComments(Request $request, Classroom $classroom, string $commentableType, string $commentableId)
    {
        $limit = $request->get('limit', 3);
        $offset = $request->get('offset', 0);

        $comments = Comment::where('commentable_type', $commentableType)
            ->where('commentable_id', $commentableId)
            ->whereNull('parent_id')
            ->with(['author', 'votes' => function($query) {
                $query->where('user_id', auth()->id());
            }])
            ->withCount(['upvotes', 'downvotes', 'replies'])
            ->orderByRaw('(SELECT COUNT(*) FROM comment_votes WHERE comment_id = comments.id AND is_upvote = 1) - (SELECT COUNT(*) FROM comment_votes WHERE comment_id = comments.id AND is_upvote = 0) DESC')
            ->orderBy('created_at', 'DESC')
            ->skip($offset)
            ->take($limit)
            ->get();

        $totalComments = Comment::where('commentable_type', $commentableType)
            ->where('commentable_id', $commentableId)
            ->whereNull('parent_id')
            ->count();

        $html = '';
        foreach ($comments as $comment) {
            $html .= view('components.comments.thread', [
                'comment' => $comment,
                'classroom' => $classroom,
                'level' => 0,
                'showReplies' => false
            ])->render();
        }

        return response()->json([
            'html' => $html,
            'hasMore' => ($offset + $limit) < $totalComments,
            'total' => $totalComments
        ]);
    }

    /**
     * Load replies for a specific comment
     */
    public function loadReplies(Request $request, Classroom $classroom, Comment $comment)
    {
        $limit = $request->get('limit', 3);
        $offset = $request->get('offset', 0);

        $replies = $comment->replies()
            ->with(['author', 'votes' => function($query) {
                $query->where('user_id', auth()->id());
            }])
            ->withCount(['upvotes', 'downvotes', 'replies'])
            ->orderByRaw('(SELECT COUNT(*) FROM comment_votes WHERE comment_id = comments.id AND is_upvote = 1) - (SELECT COUNT(*) FROM comment_votes WHERE comment_id = comments.id AND is_upvote = 0) DESC')
            ->orderBy('created_at', 'ASC') // Jika skor sama, yang tertua dulu
            ->skip($offset)
            ->take($limit)
            ->get();

        $totalReplies = $comment->replies()->count();

        $html = '';
        foreach ($replies as $reply) {
            $html .= view('components.comments.thread', [
                'comment' => $reply,
                'classroom' => $classroom,
                'level' => 1,
                'showReplies' => false
            ])->render();
        }

        return response()->json([
            'html' => $html,
            'hasMore' => ($offset + $limit) < $totalReplies,
            'total' => $totalReplies
        ]);
    }

    /**
     * Delete a comment (soft delete for moderation).
     */
    public function destroy(Classroom $classroom, Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Komentar dihapus.');
    }

    /**
     * Vote on a comment (Upvote or Downvote).
     */
    public function vote(Request $request, Classroom $classroom, Comment $comment)
    {
        $validated = $request->validate([
            'is_upvote' => ['required', 'boolean'],
        ]);

        $user = $request->user();
        $isUpvoteRequest = $validated['is_upvote'];

        $existingVote = $comment->votes()->where('user_id', $user->id)->first();
        $isUpvoted = false;
        $isDownvoted = false;

        if ($existingVote) {
            if ($existingVote->is_upvote === $isUpvoteRequest) {
                // Toggle off
                $existingVote->delete();
            } else {
                // Switch vote
                $existingVote->update(['is_upvote' => $isUpvoteRequest]);
                $isUpvoted = $isUpvoteRequest;
                $isDownvoted = !$isUpvoteRequest;
            }
        } else {
            // New vote
            $comment->votes()->create([
                'user_id' => $user->id,
                'is_upvote' => $isUpvoteRequest,
            ]);
            $isUpvoted = $isUpvoteRequest;
            $isDownvoted = !$isUpvoteRequest;
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'upvotes_count' => $comment->upvotes()->count(),
                'downvotes_count' => $comment->downvotes()->count(),
                'is_upvoted' => $isUpvoted,
                'is_downvoted' => $isDownvoted,
            ]);
        }

        return back();
    }
}
