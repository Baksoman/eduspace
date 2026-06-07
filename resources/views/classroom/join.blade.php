<x-layouts.app title="Gabung Kelas">
    <div class="max-w-md mx-auto p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Gabung ke Kelas</h1>
        <form method="POST" action="{{ route('classroom.join.process') }}" class="neo-card p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Kelas</label>
                <input type="text" name="class_code" value="{{ old('class_code') }}" required
                       class="w-full px-4 py-4 border border-gray-200 rounded-xl text-center text-2xl font-bold tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('class_code') border-red-400 @enderror"
                       placeholder="abc1234" maxlength="10">
                @error('class_code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-500 mt-2">Masukkan kode kelas yang diberikan oleh guru Anda.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('dashboard') }}" class="neo-btn-secondary px-5 py-2.5 text-sm">Batal</a>
                <button type="submit" class="neo-btn-primary px-5 py-2.5 text-sm flex-1">Gabung</button>
            </div>
        </form>
    </div>
</x-layouts.app>
