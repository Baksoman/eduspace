<x-layouts.app title="Notifications">
    <div class="max-w-2xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">
                Notifications
                @if($unreadCount > 0)
                <span class="text-sm font-medium text-gray-500">({{ $unreadCount }} unread)</span>
                @endif
            </h1>
            @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.readAll') }}">
                @csrf
                <button type="submit" class="text-sm text-indigo-600 font-medium hover:underline">Mark all as read</button>
            </form>
            @endif
        </div>

        <div class="space-y-2">
            @forelse($notifications as $notif)
            <div class="flex items-start gap-3 p-4 rounded-xl neo-card {{ $notif->isUnread() ? 'ring-2 ring-[var(--accent)]/30' : '' }} transition-colors">
                <div class="w-10 h-10 rounded-full {{ $notif->isUnread() ? 'bg-indigo-100' : 'bg-gray-100' }} flex items-center justify-center shrink-0">
                    <span class="material-icons-outlined text-lg {{ $notif->isUnread() ? 'text-indigo-600' : 'text-gray-400' }}">
                        {{ match($notif->type->value) {
                            'assignment_created' => 'assignment',
                            'assignment_due_reminder' => 'alarm',
                            'assignment_returned' => 'grading',
                            'student_submitted' => 'upload_file',
                            'private_comment_student', 'private_comment_teacher' => 'chat',
                            'class_invite' => 'person_add',
                            'announcement' => 'campaign',
                            default => 'notifications',
                        } }}
                    </span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-800">
                        @switch($notif->type->value)
                            @case('assignment_created')
                                <span class="font-semibold">{{ $notif->data['teacher_name'] ?? 'Teacher' }}</span> posted a new assignment:
                                <span class="font-medium">{{ $notif->data['classwork_title'] ?? '' }}</span>
                                @break
                            @case('assignment_returned')
                                Your assignment <span class="font-medium">{{ $notif->data['classwork_title'] ?? '' }}</span> was returned
                                @if(isset($notif->data['points']))
                                with score <span class="font-bold text-indigo-600">{{ $notif->data['points'] }}</span>
                                @endif
                                @break
                            @case('student_submitted')
                                <span class="font-semibold">{{ $notif->data['student_name'] ?? 'Student' }}</span> turned in
                                <span class="font-medium">{{ $notif->data['classwork_title'] ?? '' }}</span>
                                @break
                            @case('private_comment_teacher')
                                <span class="font-semibold">{{ $notif->data['student_name'] ?? 'Student' }}</span> left a private comment on
                                <span class="font-medium">{{ $notif->data['classwork_title'] ?? '' }}</span>
                                @break
                            @default
                                {{ json_encode($notif->data) }}
                        @endswitch
                    </p>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="text-xs text-gray-400">{{ $notif->created_at->diffForHumans() }}</span>
                        @if($notif->classroom)
                        <span class="text-xs text-gray-400">{{ $notif->classroom->name }}</span>
                        @endif
                    </div>
                </div>
                @if($notif->isUnread())
                <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                    @csrf
                    <button type="submit" class="p-1 text-indigo-400 hover:text-indigo-600" title="Mark as read">
                        <span class="material-icons-outlined text-lg">done</span>
                    </button>
                </form>
                @endif
            </div>
            @empty
            <div class="text-center py-16">
                <span class="material-icons-outlined text-5xl text-gray-300">notifications_none</span>
                <p class="text-gray-500 mt-2">No notifications yet.</p>
            </div>
            @endforelse

            {{ $notifications->links() }}
        </div>
    </div>
</x-layouts.app>
