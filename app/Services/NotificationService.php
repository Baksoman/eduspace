<?php

namespace App\Services;

use App\Enums\NotificationType;
use App\Models\Classroom;
use App\Models\Notification;
use App\Models\NotificationSetting;
use App\Models\User;

class NotificationService
{
    /**
     * Send a notification to a user.
     */
    public function notify(User $user, ?Classroom $classroom, NotificationType $type, array $data): Notification
    {
        return Notification::create([
            'user_id' => $user->id,
            'class_id' => $classroom?->id,
            'type' => $type,
            'data' => $data,
        ]);
    }

    /**
     * Notify all students in a class.
     */
    public function notifyStudents(Classroom $classroom, NotificationType $type, array $data): void
    {
        $studentIds = $classroom->students()->pluck('user_id');

        foreach ($studentIds as $studentId) {
            if ($this->isEnabled($studentId, $classroom->id, $type)) {
                Notification::create([
                    'user_id' => $studentId,
                    'class_id' => $classroom->id,
                    'type' => $type,
                    'data' => $data,
                ]);
            }
        }
    }

    /**
     * Notify all teachers in a class.
     */
    public function notifyTeachers(Classroom $classroom, NotificationType $type, array $data): void
    {
        $teacherIds = $classroom->teachers()->pluck('user_id');

        foreach ($teacherIds as $teacherId) {
            if ($this->isEnabled($teacherId, $classroom->id, $type)) {
                Notification::create([
                    'user_id' => $teacherId,
                    'class_id' => $classroom->id,
                    'type' => $type,
                    'data' => $data,
                ]);
            }
        }
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead(Notification $notification): void
    {
        $notification->markAsRead();
    }

    /**
     * Mark all notifications as read for a user.
     */
    public function markAllAsRead(User $user): void
    {
        $user->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    /**
     * Check if a notification type is enabled for a user in a class.
     */
    public function isEnabled(string $userId, ?string $classId, NotificationType $type): bool
    {
        // Check class-specific setting first
        if ($classId) {
            $setting = NotificationSetting::where('user_id', $userId)
                ->where('class_id', $classId)
                ->where('notification_type', $type->value)
                ->first();

            if ($setting) {
                return $setting->is_enabled;
            }
        }

        // Check global setting
        $global = NotificationSetting::where('user_id', $userId)
            ->whereNull('class_id')
            ->where('notification_type', $type->value)
            ->first();

        return $global ? $global->is_enabled : true; // Default enabled
    }

    /**
     * Update notification settings.
     */
    public function updateSetting(User $user, ?string $classId, string $type, bool $enabled): void
    {
        NotificationSetting::updateOrCreate(
            [
                'user_id' => $user->id,
                'class_id' => $classId,
                'notification_type' => $type,
            ],
            ['is_enabled' => $enabled]
        );
    }
}
