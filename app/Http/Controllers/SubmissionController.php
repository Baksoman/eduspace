<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Classwork;
use App\Models\Submission;
use App\Services\AttachmentService;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function __construct(
        private readonly SubmissionService $submissionService,
        private readonly AttachmentService $attachmentService,
    ) {}

    /**
     * Turn in a submission.
     */
    public function turnIn(Request $request, Classroom $classroom, Classwork $classwork, Submission $submission)
    {
        $this->submissionService->turnIn($submission);

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil dikumpulkan!'
        ]);
    }

    /**
     * Unsubmit (take back) a submission.
     */
    public function unsubmit(Request $request, Classroom $classroom, Classwork $classwork, Submission $submission)
    {
        $this->submissionService->unsubmit($submission);

        return response()->json([
            'success' => true,
            'message' => 'Pengumpulan dibatalkan.'
        ]);
    }

    /**
     * Upload attachments to submission.
     */
    public function uploadAttachments(Request $request, Classroom $classroom, Classwork $classwork, Submission $submission)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|max:10240',
        ]);

        $attachments = [];
        foreach ($request->file('files') as $file) {
            $attachment = $this->attachmentService->uploadFile($submission, $file);
            $attachments[] = $attachment;
        }

        return response()->json([
            'success' => true,
            'message' => 'File berhasil diupload',
            'attachments' => $attachments
        ]);
    }

    /**
     * Answer a question.
     */
    public function answer(Request $request, Classroom $classroom, Classwork $classwork): RedirectResponse
    {
        $validated = $request->validate([
            'question_option_id' => ['nullable', 'exists:question_options,id'],
            'answer_text' => ['nullable', 'string'],
        ]);

        $submission = $this->submissionService->getOrCreateSubmission($classwork, $request->user());
        $this->submissionService->answerQuestion($submission, $validated);
        $this->submissionService->turnIn($submission);

        return back()->with('success', 'Jawaban berhasil dikirim!');
    }
}
