<?php

namespace App\Console\Commands;

use App\Models\Submission;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupExpiredSubmissions extends Command
{
    protected $signature = 'submissions:cleanup-expired';
    protected $description = 'Clean up submissions with expired undo period';

    public function handle(): int
    {
        $expiredSubmissions = Submission::where('status', 'pending_confirmation')
            ->where('undo_expires_at', '<', now())
            ->get();

        $count = 0;

        foreach ($expiredSubmissions as $submission) {
            $submission->update([
                'status' => 'submitted',
                'undo_expires_at' => null,
            ]);
            $count++;
        }

        $this->info("Confirmed {$count} expired submissions");

        return Command::SUCCESS;
    }
}
