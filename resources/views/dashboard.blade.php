<x-layouts.app title="Home">
    <div class="p-6 max-w-screen-xl mx-auto">
        {{-- Page Header --}}
        <div class="flex items-center justify-end mb-8">
            <div class="flex items-center gap-2">
                <a href="{{ route('classroom.join') }}"
                   class="neo-btn-secondary">
                    <span class="material-icons-outlined text-lg">login</span>
                    Gabung Kelas
                </a>
                <a href="{{ route('classroom.create') }}"
                   class="neo-btn-primary">
                    <span class="material-icons-outlined text-lg">add</span>
                    Buat Kelas
                </a>
            </div>
        </div>

        {{-- Teaching Classes --}}
        @if($teachingClasses->count() > 0)
        <section class="mb-10">
            <h2 class="text-lg font-semibold neo-text-main mb-4 flex items-center gap-2">
                <span class="material-icons-outlined" style="color: var(--dark)">school</span>
                Kelas yang Diajar
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($teachingClasses as $cls)
                <a href="{{ route('classroom.show', $cls) }}" class="group block neo-card p-0 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    {{-- Card Header with Theme --}}
                    <div class="h-24 relative overflow-hidden" style="background: linear-gradient(135deg, {{ $cls->themeColors()['from'] }}, {{ $cls->themeColors()['to'] }})">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <div class="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-tl-full"></div>
                        <div class="relative p-4">
                            <h3 class="text-white font-bold text-lg truncate group-hover:underline">{{ $cls->name }}</h3>
                            <p class="text-white/80 text-sm">{{ $cls->section }}</p>
                        </div>
                    </div>
                    {{-- Card Body --}}
                    <div class="p-4">
                        <div class="flex items-center justify-between text-sm neo-text-sub">
                            <span class="flex items-center gap-1">
                                <span class="material-icons-outlined text-base">people</span>
                                {{ $cls->students_count }} siswa
                            </span>
                            <span class="flex items-center gap-1">
                                <span class="material-icons-outlined text-base">book</span>
                                {{ $cls->subject ?? '-' }}
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Enrolled Classes --}}
        @if($enrolledClasses->count() > 0)
        <section class="mb-10">
            <h2 class="text-lg font-semibold neo-text-main mb-4 flex items-center gap-2">
                <span class="material-icons-outlined" style="color: var(--dark)">menu_book</span>
                Kelas yang Diikuti
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($enrolledClasses as $cls)
                <a href="{{ route('classroom.show', $cls) }}" class="group block neo-card p-0 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <div class="h-24 relative overflow-hidden" style="background: linear-gradient(135deg, {{ $cls->themeColors()['from'] }}, {{ $cls->themeColors()['to'] }})">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <div class="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-tl-full"></div>
                        <div class="relative p-4">
                            <h3 class="text-white font-bold text-lg truncate group-hover:underline">{{ $cls->name }}</h3>
                            <p class="text-white/80 text-sm">{{ $cls->section }}</p>
                        </div>
                        {{-- Teacher avatar --}}
                        <div class="absolute top-3 right-3">
                            <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center text-white font-bold text-sm border-2 border-white/30">
                                {{ $cls->owner ? mb_strtoupper(mb_substr($cls->owner->name, 0, 1)) : '?' }}
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="text-sm neo-text-main">{{ $cls->owner?->name }}</p>
                        <div class="flex items-center justify-between text-sm neo-text-sub mt-1">
                            <span>{{ $cls->subject ?? '-' }}</span>
                            <span class="flex items-center gap-1">
                                <span class="material-icons-outlined text-base">people</span>
                                {{ $cls->students_count }}
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Empty State --}}
        @if($teachingClasses->count() === 0 && $enrolledClasses->count() === 0)
        <div class="text-center py-20">
            <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="material-icons-outlined text-5xl text-indigo-400">school</span>
            </div>
            <h2 class="text-xl font-bold text-gray-800 mb-2">Belum ada kelas</h2>
            <p class="text-gray-500 mb-6">Buat kelas baru atau gabung ke kelas yang sudah ada.</p>
            <div class="flex items-center justify-center gap-3">
                <a href="{{ route('classroom.join') }}" class="neo-btn-secondary">
                    Gabung Kelas
                </a>
                <a href="{{ route('classroom.create') }}" class="neo-btn-primary">
                    Buat Kelas
                </a>
            </div>
        </div>
        @endif

        {{-- Archived Classes --}}
        @if($archivedClasses->count() > 0)
        <section>
            <details class="group">
                <summary class="flex items-center gap-2 text-sm font-medium text-gray-500 cursor-pointer hover:text-gray-700">
                    <span class="material-icons-outlined text-base group-open:rotate-90 transition-transform">chevron_right</span>
                    Kelas Arsip ({{ $archivedClasses->count() }})
                </summary>
                <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($archivedClasses as $cls)
                    <div class="neo-card p-4 opacity-70">
                        <h4 class="font-medium neo-text-main">{{ $cls->name }}</h4>
                        <p class="text-sm neo-text-sub">{{ $cls->section }}</p>
                    </div>
                    @endforeach
                </div>
            </details>
        </section>
        @endif
    </div>
</x-layouts.app>
