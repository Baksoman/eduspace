<?php

if (!function_exists('format_file_size')) {
    function format_file_size(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $power = $bytes > 0 ? floor(log($bytes, 1024)) : 0;

        return number_format($bytes / pow(1024, $power), 1) . ' ' . $units[$power];
    }
}

if (!function_exists('time_until_deadline')) {
    function time_until_deadline(?\Carbon\Carbon $deadline): string
    {
        if (!$deadline) {
            return 'No due date';
        }

        if ($deadline->isPast()) {
            return 'Overdue';
        }

        $minutes = (int) now()->diffInMinutes($deadline);

        if ($minutes < 60) {
            return $minutes . ' menit lagi';
        }

        $hoursTotal = (int) now()->diffInHours($deadline);
        if ($hoursTotal < 24) {
            return $hoursTotal . ' jam lagi';
        }

        $days = (int) now()->diffInDays($deadline);
        $remainingHours = $hoursTotal % 24;

        if ($remainingHours > 0) {
            return $days . ' hari ' . $remainingHours . ' jam lagi';
        }

        return $days . ' hari lagi';
    }
}

if (!function_exists('is_urgent_deadline')) {
    function is_urgent_deadline(?\Carbon\Carbon $deadline): bool
    {
        if (!$deadline) {
            return false;
        }

        return $deadline->lessThan(now()->addHours(24));
    }
}
