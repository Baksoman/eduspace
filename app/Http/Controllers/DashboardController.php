<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $teachingClasses = $user->teachingClasses()
            ->active()
            ->withCount('students')
            ->latest()
            ->get();

        $enrolledClasses = $user->enrolledClasses()
            ->active()
            ->with('owner')
            ->withCount('students')
            ->latest()
            ->get();

        $archivedClasses = $user->allClasses()
            ->archived()
            ->latest()
            ->get();

        // Share with layout so sidebar doesn't re-query
        \Illuminate\Support\Facades\View::share('sidebarTeaching', $teachingClasses);
        \Illuminate\Support\Facades\View::share('sidebarEnrolled', $enrolledClasses);

        return view('dashboard', compact('teachingClasses', 'enrolledClasses', 'archivedClasses'));
    }

    public function modes(Request $request): View
    {
        $user = $request->user();

        // ------------------ SISWA DATA ------------------
        $now = now();
        $endOfWeek = now()->endOfWeek();
        $threeDaysFromNow = now()->addDays(3);

        // Get class IDs the user is enrolled in
        $enrolledClassIds = $user->enrolledClasses()->active()->pluck('classes.id');

        // All active classworks for enrolled classes with user's submissions eager loaded
        $allEnrolledClassworks = \App\Models\Classwork::with(['classroom', 'submissions' => function ($query) use ($user) {
                $query->where('student_id', $user->id);
            }])
            ->whereIn('class_id', $enrolledClassIds)
            ->where('status', 'published')
            ->get();

        // Urgency Tasks: Due within 3 days and not turned in (exclude materials)
        $urgencyTasks = $allEnrolledClassworks->filter(function ($cw) use ($threeDaysFromNow) {
            if (!$cw->due_date || $cw->type === 'material') return false;
            
            $dueDate = \Carbon\Carbon::parse($cw->due_date)->setTimeFromTimeString($cw->due_time ?? '23:59:59');
            if ($dueDate->isPast() || $dueDate->gt($threeDaysFromNow)) return false;

            $submission = $cw->submissions->first();
            return !$submission || !in_array($submission->status->value, ['turned_in', 'returned']);
        });

        // Progress Ring: Tasks due this week (excluding materials)
        $tasksThisWeek = $allEnrolledClassworks->filter(function ($cw) use ($now, $endOfWeek) {
            if (!$cw->due_date || $cw->type === 'material') return false;
            $dueDate = \Carbon\Carbon::parse($cw->due_date)->setTimeFromTimeString($cw->due_time ?? '23:59:59');
            return $dueDate->between($now->copy()->startOfWeek(), $endOfWeek);
        });

        $completedTasksThisWeek = $tasksThisWeek->filter(function ($cw) {
            $submission = $cw->submissions->first();
            return $submission && in_array($submission->status->value, ['turned_in', 'returned']);
        });

        $progressPercentage = $tasksThisWeek->count() > 0 
            ? round(($completedTasksThisWeek->count() / $tasksThisWeek->count()) * 100) 
            : 100;

        // Notifications & Tasks
        $allNotifications = $user->notifications()->latest()->take(50)->get();
        
        // Tab Wajib Dikerjakan: All active tasks that are NOT completed (exclude materials)
        $wajibTasks = $allEnrolledClassworks->filter(function ($cw) {
            if ($cw->type === 'material') return false;
            
            $submission = $cw->submissions->first();
            return !$submission || !in_array($submission->status->value, ['turned_in', 'returned']);
        })->sortBy(function($cw) {
            return $cw->due_date ? clone \Carbon\Carbon::parse($cw->due_date) : now()->addYears(10);
        });

        $infoNotifications = $allNotifications;

        // ------------------ GURU DATA ------------------
        $teachingClasses = $user->teachingClasses()->active()->with([
            'students.user',
            'classworks' => function($q) {
                $q->where('status', 'published')->latest()->take(5);
            },
            'classworks.submissions.student',
            'classworks.submissions.grade',
            'classworks.submissions.attachments',
            'classworks.submissions.answers.questionOption',
            'classworks.submissions.originalityReport',
        ])->get();

        $guruMatrix = [];
        $guruTasks = $teachingClasses
            ->flatMap(fn ($cls) => $cls->classworks->map(function ($classwork) use ($cls) {
                $classwork->dashboard_class = $cls;
                return $classwork;
            }))
            ->values();
        $guruGradingSubmissions = [];

        foreach ($teachingClasses as $cls) {
            // Pre-index submissions per classwork by student_id for O(1) lookup
            $submissionsByClasswork = [];
            foreach ($cls->classworks as $cw) {
                $submissionsByClasswork[$cw->id] = $cw->submissions->keyBy('student_id');
            }

            foreach ($cls->students as $student) {
                $studentUser = $student->user;
                if (!$studentUser) {
                    continue;
                }

                $studentData = [
                    'student' => $studentUser,
                    'class' => $cls,
                    'tasks' => [],
                    'missing_task_ids' => [],
                ];
                
                foreach ($cls->classworks as $cw) {
                    $submission = $submissionsByClasswork[$cw->id][$studentUser->id] ?? null;
                    $status = 'red'; // default: not done
                    $label = 'Belum kumpul';
                    
                    if ($submission && in_array($submission->status->value, ['turned_in', 'returned'], true)) {
                        $status = 'green';
                        $label = $submission->status->label();
                    } elseif ($submission?->is_late || ($cw->due_date && \Carbon\Carbon::parse($cw->due_date)->isPast())) {
                        $status = 'yellow'; // late
                        $label = 'Telat';
                    }

                    if ($status !== 'green') {
                        $studentData['missing_task_ids'][] = $cw->id;
                    }

                    $grade = $submission?->grade;
                    $originalityReport = $submission?->originalityReport;
                    $aiSimilarity = $originalityReport?->similarity_percentage !== null
                        ? (float) $originalityReport->similarity_percentage
                        : null;

                    if ($submission) {
                        $guruGradingSubmissions[] = [
                            'id' => $submission->id,
                            'student' => [
                                'id' => $studentUser->id,
                                'name' => $studentUser->name,
                                'email' => $studentUser->email,
                            ],
                            'classwork' => [
                                'id' => $cw->id,
                                'title' => $cw->title,
                                'points' => $cw->points ?? 100,
                                'route' => route('classwork.submissions.grade', [$cls, $cw, $submission]),
                            ],
                            'classroom' => [
                                'id' => $cls->id,
                                'name' => $cls->name,
                            ],
                            'status' => $submission->status->value,
                            'grade' => $grade ? [
                                'points' => $grade->points,
                                'feedback' => $grade->feedback,
                            ] : null,
                            'attachments' => $submission->attachments->map(fn ($attachment) => [
                                'id' => $attachment->id,
                                'name' => $attachment->title ?: basename(parse_url($attachment->url, PHP_URL_PATH) ?: 'Lampiran'),
                                'url' => $attachment->url,
                                'type' => $attachment->type->value,
                            ])->values(),
                            'answers' => $submission->answers->map(fn ($answer) => [
                                'id' => $answer->id,
                                'answer_text' => $answer->answer_text,
                                'question_option' => $answer->questionOption,
                            ])->values(),
                            'ai' => $aiSimilarity !== null ? [
                                'confidence' => round($aiSimilarity),
                                'message' => 'Kemiripan ' . round($aiSimilarity) . '%',
                            ] : null,
                        ];
                    }
                    
                    $studentData['tasks'][$cw->id] = [
                        'classwork' => $cw,
                        'submission_id' => $submission?->id,
                        'status' => $status,
                        'label' => $label,
                        'ai_similarity' => $aiSimilarity,
                    ];
                }

                foreach ($guruTasks as $task) {
                    $studentData['tasks'][$task->id] ??= [
                        'classwork' => $task,
                        'submission_id' => null,
                        'status' => 'gray',
                        'label' => $task->dashboard_class->id === $cls->id ? 'Belum ada data' : 'Di luar kelas siswa',
                        'ai_similarity' => null,
                    ];
                }

                $guruMatrix[] = $studentData;
            }
        }

        $guruMissingStudentIds = collect($guruMatrix)
            ->filter(fn ($row) => count($row['missing_task_ids']) > 0)
            ->pluck('student.id')
            ->unique()
            ->values();

        // ------------------ KELOMPOK DATA ------------------
        $managedClassIds = $user->teachingClasses()->active()->pluck('classes.id');
        $memberGroupIds = \App\Models\GroupMember::where('user_id', $user->id)->pluck('group_id');

        $groupQuery = \App\Models\Group::query()
            ->where(function ($query) use ($managedClassIds, $memberGroupIds) {
                $query->whereIn('id', $memberGroupIds)
                    ->orWhereHas('classwork', function ($classworkQuery) use ($managedClassIds) {
                        $classworkQuery->whereIn('class_id', $managedClassIds);
                    });
            });

        $userGroups = $groupQuery
        ->with([
            'classwork.classroom',
            'classwork.submissions.student',
            'classwork.submissions.attachments',
            'members.user',
            'subtasks.completedBy',
            'subtasks.assignedTo'
        ])
        ->get()
        ->map(function($group) use ($user) {
            $member = $group->members->where('user_id', $user->id)->first();
            $group->is_leader = $member ? $member->is_leader : false;

            $memberIds = $group->members->pluck('user_id');
            $submissions = $group->classwork->submissions->whereIn('student_id', $memberIds);

            $group->shared_sandbox_files = $submissions
                ->flatMap(function ($submission) {
                    return $submission->attachments
                        ->where('type', \App\Enums\AttachmentType::File)
                        ->map(function ($attachment) use ($submission) {
                            $attachment->contributor = $submission->student;
                            $attachment->submitted_at = $submission->turned_in_at ?? $submission->updated_at;
                            return $attachment;
                        });
                })
                ->sortByDesc('submitted_at')
                ->values();

            $group->members->each(function ($groupMember) use ($group, $submissions) {
                $submission = $submissions->firstWhere('student_id', $groupMember->user_id);
                $fileCount = $submission ? $submission->attachments->where('type', \App\Enums\AttachmentType::File)->count() : 0;
                $taskCount = $group->subtasks->where('assigned_to_id', $groupMember->user_id)->count()
                    + $group->subtasks->where('completed_by_id', $groupMember->user_id)->count();

                $groupMember->file_count = $fileCount;
                $groupMember->task_count = $taskCount;
                $groupMember->has_contributed = ($fileCount + $taskCount) > 0;
            });

            return $group;
        });

        $groupClasses = $userGroups
            ->groupBy(fn ($group) => $group->classwork->class_id)
            ->map(function ($groups) use ($user) {
                $classroom = $groups->first()->classwork->classroom;
                $classroom->groups_for_dashboard = $groups->values();
                $classroom->can_manage_groups = $classroom->isTeacherOrCoTeacher($user);

                if ($classroom->can_manage_groups) {
                    $classroom->group_students = $classroom->students()->with('user')->orderBy('joined_at')->get();
                    $classroom->group_classworks = $classroom->classworks()
                        ->where('status', 'published')
                        ->whereIn('type', [
                            \App\Enums\ClassworkType::Assignment,
                            \App\Enums\ClassworkType::QuizAssignment,
                        ])
                        ->orderByDesc('created_at')
                        ->get();
                } else {
                    $classroom->group_students = collect();
                    $classroom->group_classworks = collect();
                }

                return $classroom;
            })
            ->values();

        return view('dashboard.modes', compact(
            'urgencyTasks', 
            'progressPercentage', 
            'tasksThisWeek', 
            'completedTasksThisWeek',
            'wajibTasks',
            'infoNotifications',
            'guruMatrix',
            'guruTasks',
            'guruGradingSubmissions',
            'guruMissingStudentIds',
            'teachingClasses',
            'userGroups',
            'groupClasses'
        ));
    }
    public function remindStudents(Request $request)
    {
        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:users,id'
        ]);

        $teacher = $request->user();
        
        foreach ($request->student_ids as $studentId) {
            \App\Models\Notification::create([
                'user_id' => $studentId,
                'type' => \App\Enums\NotificationType::TeacherReminder,
                'data' => [
                    'message' => "Guru {$teacher->name} mengingatkan Anda untuk segera menyelesaikan tugas yang tertunda.",
                    'title' => 'Pengingat Tugas',
                ],
            ]);
        }

        return response()->json(['success' => true]);
    }
}
