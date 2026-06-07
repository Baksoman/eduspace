<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\GroupSubtask;
use App\Models\User;
use App\Models\Notification;
use App\Models\Classroom;
use App\Models\Classwork;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'classwork_id' => 'required|exists:classworks,id',
            'name' => 'required|string|max:255',
            'leader_id' => 'required|exists:users,id',
            'member_ids' => 'nullable|array',
            'member_ids.*' => 'exists:users,id',
        ]);

        $classroom = Classroom::findOrFail($validated['class_id']);
        abort_unless($classroom->isTeacherOrCoTeacher($request->user()), 403);

        $classwork = Classwork::where('id', $validated['classwork_id'])
            ->where('class_id', $classroom->id)
            ->firstOrFail();

        $memberIds = collect($validated['member_ids'] ?? [])
            ->push($validated['leader_id'])
            ->filter()
            ->unique()
            ->values();

        $validStudentIds = $classroom->students()
            ->whereIn('user_id', $memberIds)
            ->pluck('user_id');

        abort_unless($validStudentIds->count() === $memberIds->count(), 422);

        $alreadyGrouped = GroupMember::whereIn('user_id', $memberIds)
            ->whereHas('group', function ($query) use ($classwork) {
                $query->where('classwork_id', $classwork->id);
            })
            ->exists();

        abort_if($alreadyGrouped, 422);

        $group = Group::create([
            'classwork_id' => $classwork->id,
            'name' => $validated['name'],
        ]);

        foreach ($memberIds as $memberId) {
            $group->members()->create([
                'user_id' => $memberId,
                'is_leader' => $memberId === $validated['leader_id'],
            ]);
        }

        return back()->with('success', 'Kelompok berhasil dibuat.');
    }

    /**
     * Nudge a member.
     */
    public function nudge(Request $request, Group $group, User $user)
    {
        $this->ensureLeader($request, $group);

        abort_if($request->user()->is($user), 403);

        $member = GroupMember::where('group_id', $group->id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        abort_if($member->is_leader, 403);
        
        $member->increment('nudges_count');

        $link = route('classwork.show', [$group->classwork->classroom, $group->classwork]);

        // Create notification for the user
        Notification::create([
            'user_id' => $user->id,
            'class_id' => $group->classwork->class_id,
            'type' => \App\Enums\NotificationType::GroupNudge,
            'data' => [
                'message' => 'Ketua kelompokmu mengirimkan pengingat untuk segera berkontribusi di tugas: ' . $group->classwork->title,
                'link' => $link,
            ],
        ]);

        $message = 'Pengingat berhasil dikirim ke ' . $user->name;

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function nudgeAll(Request $request, Group $group)
    {
        $this->ensureLeader($request, $group);

        $group->loadMissing('classwork.classroom', 'members.user');
        $link = route('classwork.show', [$group->classwork->classroom, $group->classwork]);

        $targets = $group->members
            ->where('is_leader', false)
            ->where('user_id', '!=', $request->user()->id);

        foreach ($targets as $member) {
            $member->increment('nudges_count');

            Notification::create([
                'user_id' => $member->user_id,
                'class_id' => $group->classwork->class_id,
                'type' => \App\Enums\NotificationType::GroupNudge,
                'data' => [
                    'message' => 'Ketua kelompokmu mengirimkan pengingat untuk segera berkontribusi di tugas: ' . $group->classwork->title,
                    'link' => $link,
                ],
            ]);
        }

        $message = 'Pengingat berhasil dikirim ke anggota kelompok.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('success', $message);
    }


    /**
     * Escalate a member.
     */
    public function escalate(Request $request, Group $group, User $user)
    {
        $this->ensureLeader($request, $group);

        $member = GroupMember::where('group_id', $group->id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        abort_if($member->is_leader || $member->nudges_count < 3, 403);

        $lecturer = $group->classwork->classroom->owner; // Escalate to owner
        $link = route('classwork.show', [$group->classwork->classroom, $group->classwork]);

        Notification::create([
            'user_id' => $lecturer->id,
            'class_id' => $group->classwork->class_id,
            'type' => \App\Enums\NotificationType::GroupEscalation,
            'data' => [
                'message' => 'Eskalasi: Anggota kelompok ' . $user->name . ' tidak merespons setelah 3 kali peringatan di tugas ' . $group->classwork->title,
                'link' => $link,
            ],
        ]);

        return back()->with('success', 'Masalah berhasil dieskalasi ke pengajar.');
    }

    /**
     * Add a subtask.
     */
    public function storeSubtask(Request $request, Group $group)
    {
        $this->ensureLeader($request, $group);

        $request->validate(['title' => 'required|string|max:255']);

        $group->subtasks()->create([
            'title' => $request->title,
        ]);

        return back()->with('success', 'Sub-task berhasil ditambahkan.');
    }

    /**
     * Toggle a subtask.
     */
    public function toggleSubtask(Request $request, GroupSubtask $subtask)
    {
        $member = $this->ensureMember($request, $subtask->group);

        abort_unless($member->is_leader || $subtask->assigned_to_id === $request->user()->id, 403);

        $subtask->update([
            'is_completed' => !$subtask->is_completed,
            'completed_by_id' => !$subtask->is_completed ? $request->user()->id : null,
        ]);

        return back()->with('success', 'Status sub-task diperbarui.');
    }

    /**
     * Take an unassigned subtask.
     */
    public function takeSubtask(Request $request, GroupSubtask $subtask)
    {
        $this->ensureMember($request, $subtask->group);

        abort_unless($subtask->assigned_to_id === null || $subtask->assigned_to_id === $request->user()->id, 403);

        $subtask->update([
            'assigned_to_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Sub-task berhasil diambil.');
    }

    private function ensureMember(Request $request, Group $group): GroupMember
    {
        return GroupMember::where('group_id', $group->id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();
    }

    private function ensureLeader(Request $request, Group $group): GroupMember
    {
        $member = $this->ensureMember($request, $group);

        abort_unless($member->is_leader, 403);

        return $member;
    }
}
