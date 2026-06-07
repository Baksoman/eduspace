<?php

namespace App\Console\Commands;

use App\Models\AppNotification;
use App\Models\Assignment;
use Illuminate\Console\Command;

class SendDeadlineReminders extends Command
{
    protected $signature = 'assignments:send-reminders';
    protected $description = 'Send reminders for assignments due in 24 hours';

    public function handle(): int
    {
        $assignments = Assignment::where('due_at', '>=', now())
            ->where('due_at', '<=', now()->addDay())
            ->with('course.enrollments')
            ->get();

        $count = 0;

        foreach ($assignments as $assignment) {
            $enrollments = $assignment->course->enrollments()
                ->where('role', 'student')
                ->get();

            foreach ($enrollments as $enrollment) {
                $hasSubmitted = $assignment->submissions()
                    ->where('user_id', $enrollment->user_id)
                    ->exists();

                if (!$hasSubmitted) {
                    AppNotification::create([
                        'user_id' => $enrollment->user_id,
                        'type' => 'deadline',
                        'title' => 'Assignment Due Soon',
                        'body' => "{$assignment->title} is due in 24 hours",
                        'action_url' => route('assignments.show', $assignment),
                    ]);
                    $count++;
                }
            }
        }

        $this->info("Sent {$count} deadline reminders");

        return Command::SUCCESS;
    }
}
