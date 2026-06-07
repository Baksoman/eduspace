<?php

namespace App\Services;

use App\Enums\SubmissionStatus;
use App\Models\Classwork;
use App\Models\Grade;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GradingService
{
    /**
     * Grade a single submission.
     */
    public function grade(Submission $submission, User $grader, array $data): Grade
    {
        return DB::transaction(function () use ($submission, $grader, $data) {
            $grade = Grade::updateOrCreate(
                ['submission_id' => $submission->id],
                [
                    'grader_id' => $grader->id,
                    'points' => $data['points'] ?? null,
                    'feedback' => $data['feedback'] ?? null,
                ]
            );

            // Save rubric grades if provided
            if (!empty($data['rubric_grades'])) {
                foreach ($data['rubric_grades'] as $rg) {
                    $grade->rubricGrades()->updateOrCreate(
                        ['criteria_id' => $rg['criteria_id']],
                        [
                            'level_id' => $rg['level_id'] ?? null,
                            'points' => $rg['points'],
                        ]
                    );
                }
            }

            return $grade;
        });
    }

    /**
     * Return submission(s) to student(s) with grades.
     */
    public function returnSubmissions(array $submissionIds, User $grader): int
    {
        $count = 0;

        foreach ($submissionIds as $id) {
            $submission = Submission::find($id);
            if ($submission) {
                $submission->update([
                    'status' => SubmissionStatus::Returned,
                    'returned_at' => now(),
                ]);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Get gradebook data for a class — all students × all classwork.
     */
    public function getGradebook(string $classId): array
    {
        $classworks = Classwork::where('class_id', $classId)
            ->published()
            ->where('is_graded', true)
            ->orderBy('created_at')
            ->get();

        $submissions = Submission::whereIn('classwork_id', $classworks->pluck('id'))
            ->with(['student', 'grade'])
            ->get()
            ->groupBy('student_id');

        return [
            'classworks' => $classworks,
            'submissions' => $submissions,
        ];
    }

    /**
     * Export grades as CSV data.
     */
    public function exportGradesAsCsv(string $classId): string
    {
        $data = $this->getGradebook($classId);
        $classworks = $data['classworks'];
        $submissions = $data['submissions'];

        $csv = "Student";
        foreach ($classworks as $cw) {
            $csv .= "," . str_replace(',', ' ', $cw->title);
        }
        $csv .= ",Total\n";

        foreach ($submissions as $studentId => $studentSubs) {
            $student = $studentSubs->first()->student;
            $csv .= str_replace(',', ' ', $student->name);
            $total = 0;

            foreach ($classworks as $cw) {
                $sub = $studentSubs->firstWhere('classwork_id', $cw->id);
                $points = $sub?->grade?->points ?? '-';
                $csv .= "," . $points;
                if (is_numeric($points)) {
                    $total += $points;
                }
            }

            $csv .= "," . $total . "\n";
        }

        return $csv;
    }
}
