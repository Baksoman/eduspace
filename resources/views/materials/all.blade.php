<x-layouts.app title="Semua Materi Kelas">
    
    <div class="min-h-screen neo-bg">
        <div class="max-w-screen-2xl mx-auto p-4 sm:p-6 pt-6">

            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-2xl sm:text-3xl font-bold flex items-center gap-3" style="color: var(--text-main)">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center" style="background: linear-gradient(135deg, var(--accent), var(--dark)); box-shadow: 4px 4px 10px var(--shadow-dark), -3px -3px 8px var(--shadow-light);">
                        <span class="material-icons-outlined text-white text-2xl">folder_special</span>
                    </div>
                    Semua Materi Kelas
                </h1>
                <p class="text-sm mt-3" style="color: var(--text-sub);">
                    Akses semua materi dari kelas yang Anda ikuti dalam satu tempat
                </p>
            </div>

            {{-- Empty State --}}
            @if($classrooms->isEmpty())
                <div class="flex flex-col items-center justify-center py-20">
                    <span class="material-icons-outlined text-7xl mb-4" style="color: var(--neo-deeper);">folder_off</span>
                    <p class="text-lg font-semibold mb-2" style="color: var(--text-main);">Belum Ada Materi</p>
                    <p class="text-sm" style="color: var(--text-sub);">Tidak ada kelas dengan materi yang tersedia</p>
                </div>
            @else
                {{-- Classrooms Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($classrooms as $classroom)
                        <a href="{{ route('materials.classroom', $classroom) }}" class="am-folder-card">
                            <div class="flex items-center justify-between mb-4">
                                <div class="am-folder-icon" style="background: {{ $classroom->headerThemeGradient() }};">
                                    <span class="material-icons-outlined text-3xl text-white">folder</span>
                                </div>
                                <span class="am-folder-badge">{{ $classroom->materials_count }} File</span>
                            </div>
                            
                            <h3 class="am-folder-name">{{ $classroom->name }}</h3>
                            <p class="am-folder-sub">
                                {{ $classroom->section ? $classroom->section . ' • ' : '' }}
                                {{ $classroom->subject }}
                            </p>
                            
                            <div class="mt-3 pt-3 border-t" style="border-color: var(--neo-dark);">
                                <div class="flex items-center gap-2 text-xs" style="color: var(--text-sub);">
                                    <span class="material-icons-outlined" style="font-size: 14px;">person</span>
                                    <span>{{ $classroom->owner->name }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

        </div>
    </div>

    <style>
        /* ═══════ FOLDER CARD ═══════ */
        .am-folder-card {
            display: block;
            padding: 24px;
            border-radius: 24px;
            background: var(--bg);
            text-decoration: none;
            box-shadow: 8px 8px 20px var(--shadow-dark), -8px -8px 20px var(--shadow-light);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s forwards;
        }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .am-folder-card:hover {
            transform: translateY(-4px);
            box-shadow: 12px 12px 28px var(--shadow-dark), -12px -12px 28px var(--shadow-light);
        }

        .am-folder-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 3px 3px 8px rgba(0,0,0,0.1);
        }
        
        .am-folder-badge {
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 600;
            background: var(--bg);
            color: var(--text-main);
            box-shadow: inset 2px 2px 4px var(--shadow-dark), inset -2px -2px 4px var(--shadow-light);
        }
        
        .am-folder-name {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 4px;
            line-height: 1.3;
        }
        
        .am-folder-sub {
            font-size: 12px;
            color: var(--text-sub);
        }

        /* Stagger animation */
        .am-folder-card:nth-child(1) { animation-delay: 0.05s; }
        .am-folder-card:nth-child(2) { animation-delay: 0.10s; }
        .am-folder-card:nth-child(3) { animation-delay: 0.15s; }
        .am-folder-card:nth-child(4) { animation-delay: 0.20s; }
        .am-folder-card:nth-child(5) { animation-delay: 0.25s; }
        .am-folder-card:nth-child(6) { animation-delay: 0.30s; }
        .am-folder-card:nth-child(7) { animation-delay: 0.35s; }
        .am-folder-card:nth-child(8) { animation-delay: 0.40s; }
        .am-folder-card:nth-child(9) { animation-delay: 0.45s; }
        .am-folder-card:nth-child(10) { animation-delay: 0.50s; }
    </style>

</x-layouts.app>
