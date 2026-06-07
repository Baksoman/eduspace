<x-layouts.app title="Buat Kelas Baru">
    <div class="max-w-lg mx-auto p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Buat Kelas Baru</h1>
        <form method="POST" action="{{ route('classroom.store') }}" class="neo-card p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kelas <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Contoh: Matematika Dasar">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Seksi</label>
                <input type="text" name="section" value="{{ old('section') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Contoh: Kelas 10-A">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran</label>
                <input type="text" name="subject" value="{{ old('subject') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Contoh: Matematika">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ruangan</label>
                <input type="text" name="room" value="{{ old('room') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Contoh: R-101">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Theme</label>
                <div class="flex flex-wrap gap-2">
                    @foreach(\App\Models\Classroom::themes() as $key => $colors)
                    <label class="cursor-pointer">
                        <input type="radio" name="header_theme" value="{{ $key }}" class="sr-only peer" {{ $key === 'default' ? 'checked' : '' }}>
                        <div class="w-10 h-10 rounded-full border-2 border-transparent peer-checked:border-gray-900 peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-indigo-500 transition-all"
                             style="background: linear-gradient(135deg, {{ $colors['from'] }}, {{ $colors['to'] }})"></div>
                    </label>
                    @endforeach
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <a href="{{ route('dashboard') }}" class="neo-btn-secondary px-5 py-2.5 text-sm">Batal</a>
                <button type="submit" class="neo-btn-primary px-5 py-2.5 text-sm flex-1">Buat Kelas</button>
            </div>
        </form>
    </div>
</x-layouts.app>
