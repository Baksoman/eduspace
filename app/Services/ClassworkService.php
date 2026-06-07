<?php

namespace App\Services;

use App\Enums\ClassworkType;
use App\Enums\PostStatus;
use App\Enums\SubmissionStatus;
use App\Models\Classroom;
use App\Models\Classwork;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ClassworkService
{
    /**
     * Create a classwork of any type.
     */
    public function create(Classroom $classroom, User $author, array $data): Classwork
    {
        return DB::transaction(function () use ($classroom, $author, $data) {
            $classwork = Classwork::create([
                'class_id' => $classroom->id,
                'author_id' => $author->id,
                'type' => $data['type'],
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'topic_id' => $data['topic_id'] ?? null,
                'status' => $data['status'] ?? PostStatus::Published->value,
                'scheduled_at' => $data['scheduled_at'] ?? null,
                'published_at' => ($data['status'] ?? 'published') === 'published' ? now() : null,
                'due_date' => $data['due_date'] ?? null,
                'due_time' => $data['due_time'] ?? null,
                'is_graded' => $data['is_graded'] ?? true,
                'points' => $data['points'] ?? null,
                'attachment_mode' => $data['attachment_mode'] ?? null,
                'question_type' => $data['question_type'] ?? null,
                'allow_classmate_view' => $data['allow_classmate_view'] ?? false,
                'allow_edit_after_submit' => $data['allow_edit_after_submit'] ?? true,
                'form_url' => $data['form_url'] ?? null,
                'form_id' => $data['form_id'] ?? null,
                'originality_report_enabled' => $data['originality_report_enabled'] ?? false,
                'student_can_self_check_originality' => $data['student_can_self_check_originality'] ?? false,
            ]);

            // Create question options if multiple choice
            if (!empty($data['options']) && $classwork->isQuestion()) {
                foreach ($data['options'] as $i => $option) {
                    $classwork->questionOptions()->create([
                        'option_text' => $option['text'],
                        'is_correct' => $option['is_correct'] ?? false,
                        'order_index' => $i,
                    ]);
                }
            }

            // Auto-create submission records for all students if published
            if ($classwork->status === PostStatus::Published && !$classwork->isMaterial()) {
                $this->createSubmissionsForStudents($classwork);
            }

            return $classwork;
        });
    }

    /**
     * Update a classwork.
     */
    public function update(Classwork $classwork, array $data): Classwork
    {
        $classwork->update($data);
        return $classwork->fresh();
    }

    /**
     * Soft-delete a classwork.
     */
    public function delete(Classwork $classwork): void
    {
        $classwork->delete();
    }

    /**
     * Publish a draft or scheduled classwork.
     */
    public function publish(Classwork $classwork): void
    {
        $classwork->update([
            'status' => PostStatus::Published,
            'published_at' => now(),
            'scheduled_at' => null,
        ]);

        if (!$classwork->isMaterial()) {
            $this->createSubmissionsForStudents($classwork);
        }
    }

    /**
     * Reuse a classwork from another class.
     */
    public function reuse(Classwork $source, Classroom $targetClass, User $author): Classwork
    {
        $new = $source->replicate([
            'class_id', 'author_id', 'status', 'published_at', 'scheduled_at',
        ]);

        $new->class_id = $targetClass->id;
        $new->author_id = $author->id;
        $new->status = PostStatus::Draft;
        $new->save();

        // Copy question options
        foreach ($source->questionOptions as $opt) {
            $new->questionOptions()->create($opt->only([
                'option_text', 'is_correct', 'order_index',
            ]));
        }

        return $new;
    }

    /**
     * Create submission records for all students in the class.
     */
    private function createSubmissionsForStudents(Classwork $classwork): void
    {
        $studentIds = $classwork->classroom->students()->pluck('user_id');

        foreach ($studentIds as $studentId) {
            Submission::firstOrCreate(
                ['classwork_id' => $classwork->id, 'student_id' => $studentId],
                ['status' => SubmissionStatus::Assigned]
            );
        }
    }
}
