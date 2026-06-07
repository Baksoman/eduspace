<x-layouts.app :title="$classroom->name . ' - Settings'" :classroom="$classroom">
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Class Settings</h1>

        {{-- General Settings --}}
        <form method="POST" action="{{ route('classroom.update', $classroom) }}" class="neo-card p-6 mb-6">
            @csrf @method('PUT')
            <h2 class="text-lg font-semibold text-gray-800 mb-4">General</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Class Name</label>
                    <div class="neo-input-wrap">
                        <input type="text" name="name" value="{{ $classroom->name }}" required class="neo-input w-full text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Section</label>
                        <div class="neo-input-wrap">
                            <input type="text" name="section" value="{{ $classroom->section }}" class="neo-input w-full text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                        <div class="neo-input-wrap">
                            <input type="text" name="subject" value="{{ $classroom->subject }}" class="neo-input w-full text-sm">
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Room</label>
                    <div class="neo-input-wrap">
                        <input type="text" name="room" value="{{ $classroom->room }}" class="neo-input w-full text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stream Posting Permission</label>
                    <select name="stream_permission" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @foreach(\App\Enums\StreamPermission::cases() as $perm)
                        <option value="{{ $perm->value }}" {{ $classroom->stream_permission === $perm ? 'selected' : '' }}>{{ $perm->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Google Meet Link</label>
                    <div class="neo-input-wrap">
                        <input type="url" name="meet_link" value="{{ $classroom->meet_link }}" placeholder="https://meet.google.com/..." class="neo-input w-full text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Theme</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach(\App\Models\Classroom::themes() as $key => $colors)
                        <label class="cursor-pointer">
                            <input type="radio" name="header_theme" value="{{ $key }}" class="sr-only peer" {{ ($classroom->header_theme ?? 'default') === $key ? 'checked' : '' }}>
                            <div class="w-10 h-10 rounded-full border-2 border-transparent peer-checked:border-gray-900 peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-indigo-500 transition-all"
                                 style="background: linear-gradient(135deg, {{ $colors['from'] }}, {{ $colors['to'] }})"></div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <button type="submit" class="neo-btn-primary mt-6 px-5 py-2.5 text-sm">Save Changes</button>
        </form>

        {{-- Class Code --}}
        <div class="neo-card p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Class Code</h2>
            <div class="flex items-center justify-between mb-4">
                <p class="text-3xl font-bold tracking-widest" style="color: var(--dark)">{{ $classroom->class_code }}</p>
                <span class="px-3 py-1 text-sm font-medium rounded-full {{ $classroom->class_code_enabled ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                    {{ $classroom->class_code_enabled ? 'Active' : 'Disabled' }}
                </span>
            </div>
            <div class="flex gap-2">
                <form method="POST" action="{{ route('classroom.regenerateCode', $classroom) }}">@csrf
                    <button type="submit" class="neo-btn-secondary px-4 py-2 text-sm">Regenerate</button>
                </form>
                <form method="POST" action="{{ route('classroom.toggleCode', $classroom) }}">@csrf
                    <button type="submit" class="neo-btn-secondary px-4 py-2 text-sm">
                        {{ $classroom->class_code_enabled ? 'Disable' : 'Enable' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- Danger Zone --}}
        @if($classroom->isOwner(auth()->user()))
        <div class="neo-card p-6 ring-2 ring-red-400/50">
            <h2 class="text-lg font-semibold text-red-700 mb-4">Danger Zone</h2>
            <div class="space-y-3">
                <form method="POST" action="{{ route('classroom.archive', $classroom) }}">@csrf
                    <button type="submit" class="px-4 py-2 border border-amber-300 text-amber-700 text-sm font-medium rounded-xl hover:bg-amber-50 w-full text-left flex items-center gap-2">
                        <span class="material-icons-outlined text-base">archive</span>
                        Archive this class
                    </button>
                </form>
                <form method="POST" action="{{ route('classroom.destroy', $classroom) }}" onsubmit="return confirm('Yakin ingin menghapus kelas ini secara permanen?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2 border border-red-300 text-red-700 text-sm font-medium rounded-xl hover:bg-red-50 w-full text-left flex items-center gap-2">
                        <span class="material-icons-outlined text-base">delete_forever</span>
                        Delete this class permanently
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</x-layouts.app>
