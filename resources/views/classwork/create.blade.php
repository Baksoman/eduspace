<x-layouts.app :title="'Buat ' . ucfirst($type) . ' - ' . $classroom->name" :classroom="$classroom">
    <div class="min-h-screen neo-bg">
        <div class="max-w-4xl mx-auto p-6 pt-24">
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Buat {{ $type === 'assignment' ? 'Tugas' : ($type === 'quiz_assignment' ? 'Quiz' : 'Pertanyaan') }}
                    </h1>
                    <p class="text-gray-600 mt-2">Isi detail untuk {{ $type === 'assignment' ? 'tugas' : ($type === 'quiz_assignment' ? 'quiz' : 'pertanyaan') }} baru</p>
                </div>

                <form action="{{ route('classwork.store', $classroom) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="type" value="{{ $type }}">

                    {{-- Title --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul <span class="text-red-600">*</span>
                        </label>
                        <input type="text" name="title" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Masukkan judul...">
                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Deskripsi / Instruksi
                        </label>
                        <textarea name="description" rows="5"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Jelaskan detail tugas..."></textarea>
                    </div>

                    {{-- Topic --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Topik
                        </label>
                        <select name="topic_id"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Tanpa Topik</option>
                            @foreach($topics as $topic)
                            <option value="{{ $topic->id }}">{{ $topic->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Points & Due Date --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Poin
                            </label>
                            <input type="number" name="points" step="0.01" min="0" value="100"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Tenggat Waktu
                            </label>
                            <input type="datetime-local" name="due_date"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    {{-- File Upload --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Lampiran (opsional)
                        </label>
                        <input type="file" name="files[]" multiple
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-2">Anda dapat mengupload beberapa file sekaligus</p>
                    </div>

                    {{-- Options --}}
                    <div class="flex items-center gap-4 mb-6">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_graded" value="1" checked
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="text-sm text-gray-700">Dinilai</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="allow_edit_after_submit" value="1"
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="text-sm text-gray-700">Izinkan Edit Setelah Submit</span>
                        </label>
                    </div>

                    {{-- Actions --}}
                    <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                        <a href="{{ route('classroom.classwork', $classroom) }}"
                           class="px-6 py-3 text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 font-semibold transition">
                            Batal
                        </a>
                        <button type="submit" name="action" value="publish"
                                class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-semibold transition">
                            Terbitkan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
