<x-layouts.app :title="'Penilaian - ' . $classwork->title" :classroom="$classroom">
    <div class="min-h-screen neo-bg">
        <div class="max-w-screen-2xl mx-auto p-6">
            {{-- Header --}}
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-2">
                    <a href="{{ route('classroom.show', $classroom) }}" class="text-gray-600 hover:text-gray-900">
                        <span class="material-icons-outlined">arrow_back</span>
                    </a>
                    <h1 class="text-3xl font-bold" style="color: var(--text-main)">
                        Penilaian: {{ $classwork->title }}
                    </h1>
                </div>
                <p class="text-gray-600">
                    {{ $submissions->count() }} siswa · 
                    {{ $submissions->where('status', \App\Enums\SubmissionStatus::TurnedIn)->count() }} dikumpulkan ·
                    {{ $submissions->where('grade')->count() }} dinilai
                </p>
            </div>

            {{-- Alpine.js Data Container --}}
            <div x-data="gradingApp()" x-init="init()">
                {{-- Filter Tabs --}}
                <div class="flex gap-3 mb-6 overflow-x-auto pb-2">
                    <button @click="currentFilter = 'all'" 
                            :class="currentFilter === 'all' ? 'is-active' : ''"
                            class="filter-tab">
                        Semua ({{ $submissions->count() }})
                    </button>
                    <button @click="currentFilter = 'turned_in'" 
                            :class="currentFilter === 'turned_in' ? 'is-active' : ''"
                            class="filter-tab">
                        Dikumpulkan ({{ $submissions->where('status', \App\Enums\SubmissionStatus::TurnedIn)->count() }})
                    </button>
                    <button @click="currentFilter = 'graded'" 
                            :class="currentFilter === 'graded' ? 'is-active' : ''"
                            class="filter-tab">
                        Sudah Dinilai ({{ $submissions->filter(fn($s) => $s->grade && $s->grade->points !== null)->count() }})
                    </button>
                    <button @click="currentFilter = 'not_graded'" 
                            :class="currentFilter === 'not_graded' ? 'is-active' : ''"
                            class="filter-tab">
                        Belum Dinilai ({{ $submissions->filter(fn($s) => !$s->grade || $s->grade->points === null)->count() }})
                    </button>
                    <button @click="currentFilter = 'missing'" 
                            :class="currentFilter === 'missing' ? 'is-active' : ''"
                            class="filter-tab">
                        Belum Mengumpulkan ({{ $submissions->where('status', \App\Enums\SubmissionStatus::Assigned)->count() }})
                    </button>
                </div>

                {{-- Submissions List --}}
                <div class="grid gap-4">
                    <template x-for="submission in filteredSubmissions" :key="submission.id">
                        <div class="submission-card">
                            <div class="flex items-start justify-between gap-4">
                                {{-- Student Info --}}
                                <div class="flex items-center gap-4 flex-1">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-400 to-blue-500 flex items-center justify-center text-white font-bold">
                                        <span x-text="submission.student.name.charAt(0).toUpperCase()"></span>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900" x-text="submission.student.name"></h3>
                                        <p class="text-sm text-gray-600" x-text="submission.student.email"></p>
                                        <div class="flex items-center gap-3 mt-1">
                                            <span class="status-badge" 
                                                  :class="getStatusClass(submission.status)"
                                                  x-text="getStatusText(submission.status)"></span>
                                            <span x-show="submission.is_late" class="text-xs text-red-600 font-medium">
                                                Terlambat
                                            </span>
                                            <span x-show="submission.turned_in_at" class="text-xs text-gray-500">
                                                Dikumpulkan: <span x-text="formatDateTime(submission.turned_in_at)"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Grade Display --}}
                                <div class="text-right">
                                    <template x-if="submission.grade && submission.grade.points !== null">
                                        <div>
                                            <div class="text-2xl font-bold text-green-600">
                                                <span x-text="submission.grade.points"></span>
                                                <span class="text-lg text-gray-500">/ {{ $classwork->points ?? 100 }}</span>
                                            </div>
                                            <p class="text-xs text-gray-500">Dinilai oleh Anda</p>
                                        </div>
                                    </template>
                                    <template x-if="!submission.grade || submission.grade.points === null">
                                        <div class="text-gray-400">
                                            <span class="text-xl">-</span>
                                            <span class="text-sm">/ {{ $classwork->points ?? 100 }}</span>
                                        </div>
                                    </template>
                                </div>

                                {{-- Action Button --}}
                                <button @click="openGradeModal(submission)" class="grade-btn">
                                    <span class="material-icons-outlined">edit</span>
                                    Nilai
                                </button>
                            </div>

                            {{-- Attachments Preview --}}
                            <template x-if="submission.attachments && submission.attachments.length > 0">
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <p class="text-sm font-medium text-gray-700 mb-2">Lampiran:</p>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="attachment in submission.attachments" :key="attachment.id">
                                            <a :href="attachment.url" target="_blank" 
                                               class="attachment-chip">
                                                <span class="material-icons-outlined text-sm">attachment</span>
                                                <span x-text="attachment.title || 'File'"></span>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>

                    <template x-if="filteredSubmissions.length === 0">
                        <div class="text-center py-12 text-gray-500">
                            <span class="material-icons-outlined text-5xl">inbox</span>
                            <p class="mt-3">Tidak ada submission untuk kategori ini</p>
                        </div>
                    </template>
                </div>

                {{-- Grade Modal --}}
                <div x-show="gradeModalOpen" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center p-4"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100">
                    
                    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeGradeModal()"></div>
                    
                    <div class="relative z-10 bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden">
                        {{-- Modal Header --}}
                        <div class="p-6 border-b border-gray-200">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-900" x-text="'Nilai - ' + currentSubmission?.student.name"></h2>
                                    <p class="text-sm text-gray-600 mt-1">{{ $classwork->title }}</p>
                                </div>
                                <button @click="closeGradeModal()" class="text-gray-400 hover:text-gray-600">
                                    <span class="material-icons-outlined">close</span>
                                </button>
                            </div>
                        </div>

                        {{-- Modal Body --}}
                        <div class="p-6 overflow-y-auto max-h-[calc(90vh-200px)]">
                            {{-- Student Work --}}
                            <div class="mb-6">
                                <h3 class="font-semibold text-gray-900 mb-3">Pekerjaan Siswa</h3>
                                
                                {{-- Attachments --}}
                                <template x-if="currentSubmission?.attachments && currentSubmission.attachments.length > 0">
                                    <div class="space-y-2 mb-4">
                                        <template x-for="attachment in currentSubmission.attachments" :key="attachment.id">
                                            <a :href="attachment.url" target="_blank" 
                                               class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                                <div class="flex items-center gap-3">
                                                    <span class="material-icons-outlined text-gray-600">attachment</span>
                                                    <div class="flex-1">
                                                        <p class="font-medium text-gray-900" x-text="attachment.title || 'File'"></p>
                                                        <p class="text-xs text-gray-500" x-text="attachment.mime_type"></p>
                                                    </div>
                                                    <span class="material-icons-outlined text-gray-400">open_in_new</span>
                                                </div>
                                            </a>
                                        </template>
                                    </div>
                                </template>

                                {{-- Answers (for quiz/question) --}}
                                <template x-if="currentSubmission?.answers && currentSubmission.answers.length > 0">
                                    <div class="space-y-3">
                                        <template x-for="answer in currentSubmission.answers" :key="answer.id">
                                            <div class="p-4 bg-blue-50 rounded-lg">
                                                <p class="text-sm font-medium text-gray-700 mb-2">Jawaban:</p>
                                                <p class="text-gray-900" x-text="answer.answer_text || answer.question_option?.text || '-'"></p>
                                            </div>
                                        </template>
                                    </div>
                                </template>

                                <template x-if="(!currentSubmission?.attachments || currentSubmission.attachments.length === 0) && (!currentSubmission?.answers || currentSubmission.answers.length === 0)">
                                    <p class="text-gray-500 text-sm italic">Siswa belum mengumpulkan pekerjaan</p>
                                </template>
                            </div>

                            {{-- Grading Form --}}
                            <form @submit.prevent="submitGrade()" class="space-y-4">
                                {{-- Points --}}
                                @if($classwork->is_graded)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nilai (maks: {{ $classwork->points ?? 100 }})
                                    </label>
                                    <input type="number" 
                                           x-model="gradeForm.points" 
                                           step="0.01"
                                           min="0"
                                           max="{{ $classwork->points ?? 100 }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           placeholder="Masukkan nilai">
                                </div>
                                @endif

                                {{-- Feedback --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Umpan Balik
                                    </label>
                                    <textarea x-model="gradeForm.feedback" 
                                              rows="4"
                                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                              placeholder="Berikan komentar untuk siswa..."></textarea>
                                </div>

                                {{-- Rubric (if exists) --}}
                                @if($classwork->rubric)
                                <div>
                                    <h4 class="text-sm font-medium text-gray-700 mb-3">Rubrik Penilaian</h4>
                                    <div class="space-y-3">
                                        @foreach($classwork->rubric->criteria as $criteria)
                                        <div class="p-3 bg-gray-50 rounded-lg">
                                            <p class="font-medium text-gray-900 mb-2">{{ $criteria->name }}</p>
                                            <select x-model="gradeForm.rubric_grades.{{ $criteria->id }}" 
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                                <option value="">Pilih level...</option>
                                                @foreach($criteria->levels as $level)
                                                <option value="{{ $level->id }}" data-points="{{ $level->points }}">
                                                    {{ $level->name }} ({{ $level->points }} poin)
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                {{-- Actions --}}
                                <div class="flex justify-end gap-3 pt-4">
                                    <button type="button" @click="closeGradeModal()" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                                        Batal
                                    </button>
                                    <button type="submit" 
                                            :disabled="saving"
                                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 flex items-center gap-2">
                                        <span x-show="saving" class="material-icons-outlined animate-spin text-sm">sync</span>
                                        <span x-text="saving ? 'Menyimpan...' : 'Simpan Nilai'"></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Bulk Actions (for future: return multiple) --}}
                <div class="mt-8 flex justify-between items-center">
                    <form action="{{ route('grading.export', $classroom) }}" method="GET">
                        <button type="submit" class="export-btn">
                            <span class="material-icons-outlined">download</span>
                            Export Nilai (CSV)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function gradingApp() {
            return {
                submissions: @json($submissions),
                currentFilter: 'all',
                gradeModalOpen: false,
                currentSubmission: null,
                gradeForm: {
                    points: null,
                    feedback: '',
                    rubric_grades: {}
                },
                saving: false,

                init() {
                    console.log('Grading app initialized with', this.submissions.length, 'submissions');
                },

                get filteredSubmissions() {
                    switch(this.currentFilter) {
                        case 'turned_in':
                            return this.submissions.filter(s => s.status === 'turned_in');
                        case 'graded':
                            return this.submissions.filter(s => s.grade && s.grade.points !== null);
                        case 'not_graded':
                            return this.submissions.filter(s => !s.grade || s.grade.points === null);
                        case 'missing':
                            return this.submissions.filter(s => s.status === 'assigned' || s.status === 'missing');
                        default:
                            return this.submissions;
                    }
                },

                openGradeModal(submission) {
                    this.currentSubmission = submission;
                    this.gradeForm = {
                        points: submission.grade?.points || null,
                        feedback: submission.grade?.feedback || '',
                        rubric_grades: {}
                    };
                    this.gradeModalOpen = true;
                },

                closeGradeModal() {
                    this.gradeModalOpen = false;
                    this.currentSubmission = null;
                },

                async submitGrade() {
                    if (!this.currentSubmission || this.saving) return;
                    
                    this.saving = true;
                    
                    const formData = new FormData();
                    if (this.gradeForm.points !== null) {
                        formData.append('points', this.gradeForm.points);
                    }
                    if (this.gradeForm.feedback) {
                        formData.append('feedback', this.gradeForm.feedback);
                    }

                    try {
                        const response = await fetch(`/classes/{{ $classroom->id }}/classwork/{{ $classwork->id }}/submissions/${this.currentSubmission.id}/grade`, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json();
                        
                        if (data.success) {
                            window.location.reload();
                        } else {
                            alert('Gagal menyimpan nilai: ' + (data.message || 'Unknown error'));
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menyimpan nilai');
                    } finally {
                        this.saving = false;
                    }
                },

                getStatusClass(status) {
                    switch(status) {
                        case 'turned_in': return 'bg-green-100 text-green-800';
                        case 'returned': return 'bg-blue-100 text-blue-800';
                        case 'missing': return 'bg-red-100 text-red-800';
                        default: return 'bg-gray-100 text-gray-800';
                    }
                },

                getStatusText(status) {
                    switch(status) {
                        case 'assigned': return 'Ditugaskan';
                        case 'turned_in': return 'Dikumpulkan';
                        case 'returned': return 'Dikembalikan';
                        case 'missing': return 'Belum Mengumpulkan';
                        default: return status;
                    }
                },

                formatDateTime(dateString) {
                    if (!dateString) return '-';
                    const date = new Date(dateString);
                    return date.toLocaleString('id-ID', { 
                        day: 'numeric', 
                        month: 'short', 
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }

        .filter-tab {
            padding: 10px 20px;
            border-radius: 12px;
            border: 2px solid var(--neo-base);
            background: var(--neo-base);
            color: #7A6E63;
            font-weight: 600;
            font-size: 14px;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-tab:hover {
            background: #E8DDD0;
        }

        .filter-tab.is-active {
            background: linear-gradient(135deg, var(--accent), var(--dark));
            color: white;
            border-color: var(--accent);
        }

        .submission-card {
            padding: 24px;
            background: white;
            border-radius: 16px;
            border: 2px solid #E8DDD0;
            transition: all 0.2s ease;
        }

        .submission-card:hover {
            border-color: #D4C4B0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .grade-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            background: linear-gradient(135deg, var(--accent), var(--dark));
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .grade-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .attachment-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #F3F4F6;
            border-radius: 8px;
            font-size: 13px;
            color: #4B5563;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .attachment-chip:hover {
            background: #E5E7EB;
        }

        .export-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: white;
            border: 2px solid var(--neo-deeper);
            color: var(--neo-deeper);
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .export-btn:hover {
            background: var(--neo-base);
        }
    </style>
</x-layouts.app>
