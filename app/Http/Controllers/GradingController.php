<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Classwork;
use App\Models\Submission;
use App\Services\GradingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GradingController extends Controller
{
    public function __construct(
        private readonly GradingService $gradingService
    ) {}

    /**
     * Show grading view for a classwork.
     */
    public function show(Request $request, Classroom $classroom, Classwork $classwork): View
    {
        $submissions = $classwork->submissions()
            ->with(['student', 'grade.rubricGrades', 'attachments', 'answers.questionOption'])
            ->get();

        $classwork->load('rubric.criteria.levels');

        return view('grading.show', compact('classroom', 'classwork', 'submissions'));
    }

    /**
     * Grade a single submission.
     */
    public function grade(Request $request, Classroom $classroom, Classwork $classwork, Submission $submission)
    {
        $validated = $request->validate([
            'points' => ['nullable', 'numeric', 'min:0'],
            'feedback' => ['nullable', 'string'],
            'rubric_grades' => ['nullable', 'array'],
            'rubric_grades.*.criteria_id' => ['required_with:rubric_grades', 'string'],
            'rubric_grades.*.level_id' => ['nullable', 'string'],
            'rubric_grades.*.points' => ['required_with:rubric_grades', 'numeric'],
        ]);

        $this->gradingService->grade($submission, $request->user(), $validated);

        return response()->json([
            'success' => true,
            'message' => 'Nilai berhasil disimpan'
        ]);
    }

    /**
     * Return submissions to students (bulk).
     */
    public function returnSubmissions(Request $request, Classroom $classroom, Classwork $classwork): RedirectResponse
    {
        $validated = $request->validate([
            'submission_ids' => ['required', 'array'],
            'submission_ids.*' => ['required', 'string'],
        ]);

        $count = $this->gradingService->returnSubmissions($validated['submission_ids'], $request->user());

        return back()->with('success', "{$count} tugas berhasil dikembalikan.");
    }

    /**
     * Export grades as CSV.
     */
    public function export(Classroom $classroom): StreamedResponse
    {
        $csv = $this->gradingService->exportGradesAsCsv($classroom->id);

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, "grades-{$classroom->name}.csv", [
            'Content-Type' => 'text/csv',
        ]);
    }
}
