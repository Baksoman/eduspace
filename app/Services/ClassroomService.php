<?php

namespace App\Services;

use App\Enums\ClassMemberRole;
use App\Models\Classroom;
use App\Models\ClassMember;
use App\Models\User;
use App\Support\ClassCodeGenerator;
use Illuminate\Support\Facades\DB;

class ClassroomService
{
    /**
     * Create a new class and add the owner as a teacher member.
     */
    public function create(User $owner, array $data): Classroom
    {
        return DB::transaction(function () use ($owner, $data) {
            $classroom = Classroom::create([
                'owner_id' => $owner->id,
                'name' => $data['name'],
                'section' => $data['section'] ?? null,
                'subject' => $data['subject'] ?? null,
                'room' => $data['room'] ?? null,
                'class_code' => ClassCodeGenerator::generate(),
                'header_theme' => $data['header_theme'] ?? 'default',
                'stream_permission' => $data['stream_permission'] ?? 'all',
            ]);

            // Add owner as teacher member
            ClassMember::create([
                'class_id' => $classroom->id,
                'user_id' => $owner->id,
                'role' => ClassMemberRole::Teacher,
            ]);

            return $classroom;
        });
    }

    /**
     * Update class settings.
     */
    public function update(Classroom $classroom, array $data): Classroom
    {
        $classroom->update(array_filter($data, fn($v) => $v !== null));
        return $classroom->fresh();
    }

    /**
     * Archive a class.
     */
    public function archive(Classroom $classroom): void
    {
        $classroom->update(['archived_at' => now()]);
    }

    /**
     * Unarchive a class.
     */
    public function unarchive(Classroom $classroom): void
    {
        $classroom->update(['archived_at' => null]);
    }

    /**
     * Soft-delete a class.
     */
    public function delete(Classroom $classroom): void
    {
        $classroom->delete();
    }

    /**
     * Copy a class with all its classwork structure.
     */
    public function copyClass(Classroom $source, User $owner, string $newName): Classroom
    {
        return DB::transaction(function () use ($source, $owner, $newName) {
            $newClass = $this->create($owner, [
                'name' => $newName,
                'section' => $source->section,
                'subject' => $source->subject,
                'room' => $source->room,
                'header_theme' => $source->header_theme,
                'stream_permission' => $source->stream_permission->value,
            ]);

            // Copy topics
            $topicMap = [];
            foreach ($source->topics as $topic) {
                $newTopic = $newClass->topics()->create([
                    'name' => $topic->name,
                    'order_index' => $topic->order_index,
                ]);
                $topicMap[$topic->id] = $newTopic->id;
            }

            // Copy classworks (without submissions)
            foreach ($source->classworks()->withTrashed()->whereNull('deleted_at')->get() as $cw) {
                $newCw = $newClass->classworks()->create([
                    'topic_id' => $cw->topic_id ? ($topicMap[$cw->topic_id] ?? null) : null,
                    'author_id' => $owner->id,
                    'type' => $cw->type,
                    'title' => $cw->title,
                    'description' => $cw->description,
                    'status' => 'draft',
                    'is_graded' => $cw->is_graded,
                    'points' => $cw->points,
                    'attachment_mode' => $cw->attachment_mode,
                    'question_type' => $cw->question_type,
                    'allow_classmate_view' => $cw->allow_classmate_view,
                    'allow_edit_after_submit' => $cw->allow_edit_after_submit,
                    'originality_report_enabled' => $cw->originality_report_enabled,
                    'order_index' => $cw->order_index,
                ]);

                // Copy question options
                foreach ($cw->questionOptions as $opt) {
                    $newCw->questionOptions()->create([
                        'option_text' => $opt->option_text,
                        'is_correct' => $opt->is_correct,
                        'order_index' => $opt->order_index,
                    ]);
                }
            }

            return $newClass;
        });
    }

    /**
     * Regenerate class code.
     */
    public function regenerateCode(Classroom $classroom): string
    {
        $newCode = ClassCodeGenerator::generate();
        $classroom->update(['class_code' => $newCode]);
        return $newCode;
    }

    /**
     * Disable class code (prevent joining).
     */
    public function disableCode(Classroom $classroom): void
    {
        $classroom->update(['class_code_enabled' => false]);
    }

    /**
     * Enable class code.
     */
    public function enableCode(Classroom $classroom): void
    {
        $classroom->update(['class_code_enabled' => true]);
    }

    /**
     * Add a member to the class.
     */
    public function addMember(Classroom $classroom, User $user, ClassMemberRole $role): ClassMember
    {
        return ClassMember::firstOrCreate(
            ['class_id' => $classroom->id, 'user_id' => $user->id],
            ['role' => $role]
        );
    }

    /**
     * Remove a member from the class.
     */
    public function removeMember(Classroom $classroom, User $user): void
    {
        ClassMember::where('class_id', $classroom->id)
            ->where('user_id', $user->id)
            ->delete();
    }

    /**
     * Mute/unmute a student.
     */
    public function toggleMute(Classroom $classroom, User $user): bool
    {
        $member = ClassMember::where('class_id', $classroom->id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $member->update(['is_muted' => !$member->is_muted]);
        return $member->is_muted;
    }

    /**
     * Join class by code.
     */
    public function joinByCode(string $code, User $user): ?Classroom
    {
        $classroom = Classroom::where('class_code', $code)
            ->where('class_code_enabled', true)
            ->whereNull('archived_at')
            ->first();

        if (!$classroom) {
            return null;
        }

        if ($user->isMemberOf($classroom->id)) {
            return $classroom;
        }

        $this->addMember($classroom, $user, ClassMemberRole::Student);

        return $classroom;
    }
}
