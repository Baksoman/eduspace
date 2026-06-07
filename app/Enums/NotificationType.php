<?php

namespace App\Enums;

enum NotificationType: string
{
    // Teacher notifications
    case StudentSubmitted = 'student_submitted';
    case PrivateCommentTeacher = 'private_comment_teacher';
    case StudentJoined = 'student_joined';
    case NewStreamComment = 'new_stream_comment';

    // Student notifications
    case AssignmentCreated = 'assignment_created';
    case AssignmentReturned = 'assignment_returned';
    case PrivateCommentStudent = 'private_comment_student';
    case NewAnnouncement = 'new_announcement';
    // Group Hub
    case GroupNudge = 'group_nudge';
    case GroupEscalation = 'group_escalation';
    case TeacherReminder = 'teacher_reminder';

    public function label(): string
    {
        return match ($this) {
            self::StudentSubmitted => 'Student submitted work',
            self::PrivateCommentTeacher => 'Private comment from student',
            self::StudentJoined => 'Student joined class',
            self::NewStreamComment => 'New comment on stream',
            self::AssignmentCreated => 'New assignment posted',
            self::AssignmentReturned => 'Assignment returned',
            self::PrivateCommentStudent => 'Private comment from teacher',
            self::NewAnnouncement => 'New announcement',
            self::StreamComment => 'Comment on a post',
            self::GroupNudge => 'Group nudge reminder',
            self::GroupEscalation => 'Group escalation alert',
            self::TeacherReminder => 'Teacher task reminder',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::StudentSubmitted => 'upload_file',
            self::PrivateCommentTeacher, self::PrivateCommentStudent => 'chat_bubble',
            self::StudentJoined => 'person_add',
            self::NewStreamComment, self::StreamComment => 'comment',
            self::AssignmentCreated => 'assignment',
            self::AssignmentReturned => 'assignment_return',
            self::NewAnnouncement => 'campaign',
            self::GroupNudge, self::TeacherReminder => 'notifications_active',
            self::GroupEscalation => 'warning',
        };
    }
}
