<?php

namespace App\Http\Controllers;

use App\Enums\ClassMemberRole;
use App\Models\Classroom;
use App\Models\User;
use App\Services\ClassroomService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function __construct(
        private readonly ClassroomService $classroomService
    ) {}

    /**
     * Show the class stream (default tab).
     */
    public function show(Request $request, Classroom $classroom): View
    {
        $user = $request->user();
        $membership = $classroom->members()->where('user_id', $user->id)->firstOrFail();

        $posts = $classroom->streamPosts()
            ->published()
            ->ordered()
            ->with(['author', 'attachments'])
            ->with(['comments' => function ($q) {
                $q->with(['author', 'upvotes', 'downvotes', 'replies' => function($r) {
                      $r->with(['author', 'upvotes', 'downvotes'])
                        ->withCount(['upvotes', 'downvotes'])
                        ->orderByRaw('(upvotes_count - downvotes_count) DESC')
                        ->orderBy('created_at');
                  }])
                  ->withCount(['upvotes', 'downvotes'])
                  ->orderByRaw('(upvotes_count - downvotes_count) DESC')
                  ->orderBy('created_at');
            }])
            ->paginate(20);

        return view('classroom.stream', compact('classroom', 'membership', 'posts'));
    }

    /**
     * Show materi (materials) tab with smart auto-categorization.
     */
    public function materi(Request $request, Classroom $classroom): View
    {
        $user = $request->user();
        $membership = $classroom->members()->where('user_id', $user->id)->firstOrFail();

        // Zero-Effort Categorization: Smart folder organization
        // Get all topics ordered by week/sequence
        $topics = $classroom->topics()->orderBy('order_index')->get();
        
        // Get all attachments from published classworks and stream posts
        $classworks = $classroom->classworks()->published()->with(['attachments', 'topic'])->get();
        $streamPosts = $classroom->streamPosts()->published()->with('attachments')->get();

        $folders = [];

        // Auto-organize by Mata Kuliah → Minggu/Topik
        foreach ($topics as $topic) {
            $topicAttachments = collect();
            
            // Collect all attachments for this topic
            foreach ($classworks->where('topic_id', $topic->id) as $cw) {
                foreach ($cw->attachments as $att) {
                    $topicAttachments->push([
                        'attachment' => $att,
                        'source' => $cw,
                        'uploaded_at' => $att->created_at ?? $cw->created_at
                    ]);
                }
            }
            
            if ($topicAttachments->count() > 0) {
                $folders[] = [
                    'id' => 'topic_' . $topic->id,
                    'name' => $topic->name,
                    'type' => 'topic',
                    'items' => $topicAttachments->sortByDesc('uploaded_at')
                ];
            }
        }

        // General folder for uncategorized materials
        $generalAttachments = collect();
        
        // Uncategorized classwork materials
        foreach ($classworks->where('topic_id', null) as $cw) {
            foreach ($cw->attachments as $att) {
                $generalAttachments->push([
                    'attachment' => $att,
                    'source' => $cw,
                    'uploaded_at' => $att->created_at ?? $cw->created_at
                ]);
            }
        }

        // Stream post materials
        foreach ($streamPosts as $post) {
            foreach ($post->attachments as $att) {
                $generalAttachments->push([
                    'attachment' => $att,
                    'source' => $post,
                    'uploaded_at' => $att->created_at ?? $post->created_at
                ]);
            }
        }

        if ($generalAttachments->count() > 0) {
            $folders[] = [
                'id' => 'general',
                'name' => 'Umum (Belum Terkategori)',
                'type' => 'general',
                'items' => $generalAttachments->sortByDesc('uploaded_at')
            ];
        }

        return view('classroom.materi', compact('classroom', 'membership', 'folders', 'topics'));
    }

    /**
     * Show classwork (tugas) tab.
     */
    public function classwork(Request $request, Classroom $classroom): View
    {
        $user = $request->user();
        $membership = $classroom->members()->where('user_id', $user->id)->firstOrFail();

        $topics = $classroom->topics()->orderBy('order_index')->get();
        
        $classworks = $classroom->classworks()
            ->published()
            ->whereIn('type', [\App\Enums\ClassworkType::Assignment, \App\Enums\ClassworkType::QuizAssignment])
            ->with(['topic', 'submissions' => function($q) {
                $q->with('grade');
            }])
            ->withCount('submissions')
            ->orderBy('due_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('classroom.classwork', compact('classroom', 'membership', 'topics', 'classworks'));
    }

    /**
     * Show people tab.
     */
    public function people(Request $request, Classroom $classroom): View
    {
        $membership = $classroom->members()->where('user_id', $request->user()->id)->firstOrFail();

        $teachers = $classroom->teachers()->with('user')->get();
        $students = $classroom->students()->with('user')->orderBy('joined_at')->get();

        return view('classroom.people', compact('classroom', 'membership', 'teachers', 'students'));
    }

    /**
     * Show settings tab.
     */
    public function settings(Request $request, Classroom $classroom): View
    {
        $membership = $classroom->members()->where('user_id', $request->user()->id)->firstOrFail();

        return view('classroom.settings', compact('classroom', 'membership'));
    }

    /**
     * Show create class form.
     */
    public function create(): View
    {
        return view('classroom.create');
    }

    /**
     * Store a new class.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'section' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
            'header_theme' => ['nullable', 'string', 'max:100'],
        ]);

        $classroom = $this->classroomService->create($request->user(), $validated);

        return redirect()->route('classroom.show', $classroom)
            ->with('success', 'Kelas berhasil dibuat!');
    }

    /**
     * Update class settings.
     */
    public function update(Request $request, Classroom $classroom): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'section' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
            'header_theme' => ['nullable', 'string', 'max:100'],
            'stream_permission' => ['nullable', 'in:all,students_comment_only,teacher_only'],
            'meet_link' => ['nullable', 'url', 'max:500'],
        ]);

        $this->classroomService->update($classroom, $validated);

        return back()->with('success', 'Pengaturan kelas diperbarui!');
    }

    /**
     * Archive a class.
     */
    public function archive(Classroom $classroom): RedirectResponse
    {
        $this->classroomService->archive($classroom);
        return redirect()->route('dashboard')->with('success', 'Kelas diarsipkan.');
    }

    /**
     * Unarchive a class.
     */
    public function unarchive(Classroom $classroom): RedirectResponse
    {
        $this->classroomService->unarchive($classroom);
        return redirect()->route('dashboard')->with('success', 'Kelas diaktifkan kembali.');
    }

    /**
     * Delete a class permanently.
     */
    public function destroy(Classroom $classroom): RedirectResponse
    {
        $this->classroomService->delete($classroom);
        return redirect()->route('dashboard')->with('success', 'Kelas dihapus.');
    }

    /**
     * Copy a class.
     */
    public function copy(Request $request, Classroom $classroom): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $newClass = $this->classroomService->copyClass($classroom, $request->user(), $validated['name']);

        return redirect()->route('classroom.show', $newClass)
            ->with('success', 'Kelas berhasil disalin!');
    }

    /**
     * Show join class form.
     */
    public function joinForm(): View
    {
        return view('classroom.join');
    }

    /**
     * Join a class by code.
     */
    public function join(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_code' => ['required', 'string', 'max:10'],
        ]);

        $classroom = $this->classroomService->joinByCode($validated['class_code'], $request->user());

        if (!$classroom) {
            return back()->withErrors(['class_code' => 'Kode kelas tidak valid atau sudah dinonaktifkan.']);
        }

        return redirect()->route('classroom.show', $classroom)
            ->with('success', 'Berhasil bergabung ke kelas!');
    }

    /**
     * Regenerate class code.
     */
    public function regenerateCode(Classroom $classroom): RedirectResponse
    {
        $this->classroomService->regenerateCode($classroom);
        return back()->with('success', 'Kode kelas diperbarui.');
    }

    /**
     * Toggle class code enabled/disabled.
     */
    public function toggleCode(Classroom $classroom): RedirectResponse
    {
        if ($classroom->class_code_enabled) {
            $this->classroomService->disableCode($classroom);
        } else {
            $this->classroomService->enableCode($classroom);
        }

        return back()->with('success', 'Status kode kelas diperbarui.');
    }

    /**
     * Upload file directly to Materi with smart categorization.
     */
    public function uploadMateri(Request $request, Classroom $classroom)
    {
        if ($request->user()->cannot('update', $classroom)) {
            abort(403);
        }

        $request->validate([
            'file' => 'required|file|max:51200',
            'topic_id' => 'nullable|exists:topics,id',
        ]);

        $file = $request->file('file');
        
        // Upload attachment using attachment service
        $attachmentService = app(\App\Services\AttachmentService::class);
        $attachment = $attachmentService->uploadFile($classroom, $file);

        // Smart categorization: assign to topic if provided
        if ($request->filled('topic_id')) {
            $attachment->update(['topic_id' => $request->topic_id]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil diunggah!',
            'attachment' => $attachment
        ]);
    }
}
