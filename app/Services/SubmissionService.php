<?php

namespace App\Services;

use App\Enums\SubmissionStatus;
use App\Models\Classwork;
use App\Models\Submission;
use App\Models\User;

class SubmissionService
{
    /**
     * Student turns in their submission.
     */
    public function turnIn(Submission $submission): void
    {
        $isLate = $submission->classwork->isOverdue();

        $submission->update([
            'status' => SubmissionStatus::TurnedIn,
            'is_late' => $isLate,
            'turned_in_at' => now(),
            'unsubmitted_at' => null,
        ]);
    }

    /**
     * Student unsubmits (takes back) their submission.
     */
    public function unsubmit(Submission $submission): void
    {
        $submission->update([
            'status' => SubmissionStatus::Assigned,
            'unsubmitted_at' => now(),
        ]);
    }

    /**
     * Answer a question (short answer or multiple choice).
     */
    public function answerQuestion(Submission $submission, array $data): void
    {
        $submission->answers()->updateOrCreate(
            ['submission_id' => $submission->id],
            [
                'question_option_id' => $data['question_option_id'] ?? null,
                'answer_text' => $data['answer_text'] ?? null,
            ]
        );
    }

    /**
     * Mark overdue submissions as missing.
     */
    public function markOverdueMissing(Classwork $classwork): int
    {
        if (!$classwork->isOverdue()) {
            return 0;
        }

        return $classwork->submissions()
            ->where('status', SubmissionStatus::Assigned)
            ->update(['status' => SubmissionStatus::Missing]);
    }

    /**
     * Get or create a submission for a student.
     */
    public function getOrCreateSubmission(Classwork $classwork, User $student): Submission
    {
        return Submission::firstOrCreate(
            ['classwork_id' => $classwork->id, 'student_id' => $student->id],
            ['status' => SubmissionStatus::Assigned]
        );
    }
}
