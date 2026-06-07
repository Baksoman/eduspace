<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Classwork;
use App\Services\AttachmentService;
use App\Services\ClassworkService;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassworkController extends Controller
{
    public function __construct(
        private readonly ClassworkService $classworkService,
        private readonly AttachmentService $attachmentService,
        private readonly SubmissionService $submissionService,
    ) {}

    /**
     * Show a single classwork detail.
     */
    public function show(Request $request, Classroom $classroom, Classwork $classwork): View
    {
        $user = $request->user();
        $membership = $classroom->members()->where('user_id', $user->id)->firstOrFail();

        $classwork->load(['author', 'attachments', 'topic', 'questionOptions', 'rubric.criteria.levels']);

        // For students, get or create their submission
        $submission = null;
        if ($membership->isStudent() && !$classwork->isMaterial()) {
            $submission = $this->submissionService->getOrCreateSubmission($classwork, $user);
            $submission->load(['attachments', 'grade', 'answers']);
            $submission->load(['privateComments' => function($q) {
                $q->with(['author', 'upvotes', 'downvotes', 'replies' => function($r) {
                      $r->with(['author', 'upvotes', 'downvotes'])
                        ->withCount(['upvotes', 'downvotes'])
                        ->orderByRaw('(upvotes_count - downvotes_count) DESC')
                        ->orderBy('created_at');
                  }])
                  ->withCount(['upvotes', 'downvotes'])
                  ->orderByRaw('(upvotes_count - downvotes_count) DESC')
                  ->orderBy('created_at');
            }]);
        }

        // For teachers, get all submissions
        $submissions = null;
        if ($membership->isTeacherOrCoTeacher()) {
            $submissions = $classwork->submissions()
                ->with(['student', 'grade', 'attachments'])
                ->get();
        }

        // For group leader check (Co-Guru)
        $userGroup = \App\Models\GroupMember::with('group')
            ->where('user_id', $user->id)
            ->whereHas('group', function ($q) use ($classwork) {
                $q->where('classwork_id', $classwork->id);
            })->first();
            
        $isGroupLeader = $userGroup && $userGroup->is_leader;
        $group = $userGroup ? $userGroup->group : null;

        // Load public comments thread
        $comments = $classwork->comments()
            ->topLevel()
            ->public()
            ->with(['author', 'upvotes', 'downvotes', 'replies' => function($r) {
                  $r->with(['author', 'upvotes', 'downvotes'])
                    ->withCount(['upvotes', 'downvotes'])
                    ->orderByRaw('(upvotes_count - downvotes_count) DESC')
                    ->orderBy('created_at', 'ASC')
                    ->limit(3);
              }])
            ->withCount(['upvotes', 'downvotes', 'replies'])
            ->orderByRaw('(SELECT COUNT(*) FROM comment_votes WHERE comment_id = comments.id AND is_upvote = 1) - (SELECT COUNT(*) FROM comment_votes WHERE comment_id = comments.id AND is_upvote = 0) DESC')
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('classwork.show', compact('classroom', 'classwork', 'membership', 'submission', 'submissions', 'isGroupLeader', 'group', 'comments'));
    }

    /**
     * Show create classwork form.
     */
    public function create(Request $request, Classroom $classroom): View
    {
        $topics = $classroom->topics()->orderBy('order_index')->get();
        $type = $request->query('type', 'assignment');

        return view('classwork.create', compact('classroom', 'topics', 'type'));
    }

    /**
     * Store new classwork.
     */
    public function store(Request $request, Classroom $classroom): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:assignment,quiz_assignment,question,material'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'topic_id' => ['nullable', 'exists:topics,id'],
            'due_date' => ['nullable', 'date'],
            'due_time' => ['nullable', 'date_format:H:i'],
            'points' => ['nullable', 'numeric', 'min:0'],
            'is_graded' => ['nullable', 'boolean'],
            'attachment_mode' => ['nullable', 'in:view,edit,copy'],
            'question_type' => ['nullable', 'in:short_answer,multiple_choice'],
            'allow_classmate_view' => ['nullable', 'boolean'],
            'allow_edit_after_submit' => ['nullable', 'boolean'],
            'originality_report_enabled' => ['nullable', 'boolean'],
            'action' => ['nullable', 'in:publish,draft,schedule'],
            'scheduled_at' => ['nullable', 'date', 'after:now'],
            'options' => ['nullable', 'array'],
            'options.*.text' => ['required_with:options', 'string'],
            'options.*.is_correct' => ['nullable', 'boolean'],
            'files.*' => ['nullable', 'file', 'max:10240'],
        ]);

        $action = $validated['action'] ?? 'publish';
        $validated['status'] = match ($action) {
            'draft' => 'draft',
            'schedule' => 'scheduled',
            default => 'published',
        };

        $classwork = $this->classworkService->create($classroom, $request->user(), $validated);

        // Handle file uploads
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $this->attachmentService->uploadFile($classwork, $file);
            }
        }

        return redirect()->route('classroom.classwork', $classroom)
            ->with('success', 'Classwork berhasil dibuat!');
    }

    /**
     * Update classwork.
     */
    public function update(Request $request, Classroom $classroom, Classwork $classwork): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'topic_id' => ['nullable', 'exists:topics,id'],
            'due_date' => ['nullable', 'date'],
            'due_time' => ['nullable', 'date_format:H:i'],
            'points' => ['nullable', 'numeric', 'min:0'],
        ]);

        $this->classworkService->update($classwork, $validated);

        return back()->with('success', 'Classwork diperbarui.');
    }

    /**
     * Delete classwork.
     */
    public function destroy(Classroom $classroom, Classwork $classwork): RedirectResponse
    {
        $this->classworkService->delete($classwork);

        return redirect()->route('classroom.classwork', $classroom)
            ->with('success', 'Classwork dihapus.');
    }
}
