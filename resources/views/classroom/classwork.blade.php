<x-layouts.app :title="$classroom->name . ' - Tugas'" :classroom="$classroom">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=DM+Sans:wght@300;400;500;600&display=swap');

        :root {
            --bg: #F4F1EA;
            --bg-mid: #EDE8DF;
            --bg-surf: #E6DAC8;
            --bg-deep: #CBB9A4;
            --tx: #2E2018;
            --tx2: #5A3F2E;
            --tm: #8A6E5B;
            --acc: #7A5540;
            --acc2: #9B6040;
            --no: 5px 5px 12px #C3B09C, -5px -5px 12px #FFFEF6;
            --no-sm: 3px 3px 8px #C3B09C, -3px -3px 8px #FFFEF6;
            --ni: inset 4px 4px 10px #C0AD99, inset -4px -4px 10px #FFFDF4;
            --np: inset 3px 3px 8px #BBAD9A, inset -1px -1px 4px #FFFCF2;
            --r1: 10px;
            --r2: 16px;
            --r3: 22px;
            --grn-bg: #D5EDDF;
            --grn-tx: #1A4A2E;
            --amb-bg: #EEE0C5;
            --amb-tx: #4A3010;
            --red-bg: #F0D5CF;
            --red-tx: #4A1A10;
        }

        .cw-page {
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--tx);
            padding: 2rem 2.5rem;
            min-height: 100vh;
        }

        .cw-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        /* ─── HEADER ───────────────────────────── */
        .cw-header {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 2rem;
        }

        .cw-header-btns {
            display: flex;
            gap: 0.5rem;
        }

        /* ─── LAYOUT: Main + Sidebar ─────────── */
        .cw-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 45rem;
            gap: 2rem;
            align-items: start;
        }

        @media (max-width: 900px) {
            .cw-layout {
                grid-template-columns: 1fr;
            }
            .cw-sidebar {
                order: -1;
            }
            .cw-page {
                padding: 1.5rem 1rem;
            }
        }

        /* ═══ SIDEBAR (Topics) ═══ */
        .cw-sidebar {
            position: sticky;
            top: 5.5rem;
            background: var(--bg);
            border-radius: var(--r2);
            box-shadow: var(--no);
            padding: 0.5rem;
        }

        .topic-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
            padding: 0.7rem 0.85rem;
            border: none;
            background: transparent;
            border-radius: var(--r1);
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--tx2);
            text-align: left;
            cursor: pointer;
            transition: all .14s;
        }

        .topic-item:hover {
            background: var(--bg-mid);
        }

        .topic-item.is-active {
            background: var(--bg-surf);
            box-shadow: var(--ni);
            color: var(--acc);
            font-weight: 600;
        }

        .topic-icon {
            font-size: 20px;
            color: var(--tm);
            flex-shrink: 0;
        }

        .topic-item.is-active .topic-icon {
            color: var(--acc);
        }

        .topic-name {
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .topic-divider {
            height: 1px;
            background: var(--bg-surf);
            margin: 0.5rem 0.5rem;
        }

        /* ═══ MAIN (Classwork List) ═══ */
        .cw-main {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        /* ─── CLASSWORK CARD ───────────────────── */
        .cw-card {
            background: var(--bg);
            border-radius: var(--r2);
            box-shadow: var(--no);
            overflow: hidden;
            border: 2px solid transparent;
            transition: all .2s;
        }

        .cw-card:hover {
            box-shadow: 6px 6px 16px #C3B09C, -6px -6px 16px #FFFEF6;
            border-color: var(--bg-surf);
        }

        /* Card Header */
        .cw-card-header {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 1.1rem 1.25rem;
            border-bottom: 1px solid var(--bg-surf);
            position: relative;
        }

        .cw-card-header.type-assignment {
            border-left: 4px solid var(--acc);
        }

        .cw-card-header.type-quiz {
            border-left: 4px solid #5A3F2E;
        }

        .cw-card-header.type-material {
            border-left: 4px solid #3B6D40;
        }

        .cw-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            box-shadow: var(--ni);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .cw-icon .material-icons-outlined {
            font-size: 20px;
        }

        .cw-card-header.type-assignment .cw-icon {
            background: var(--bg-surf);
            color: var(--acc);
        }

        .cw-card-header.type-quiz .cw-icon {
            background: var(--amb-bg);
            color: var(--amb-tx);
        }

        .cw-card-header.type-material .cw-icon {
            background: var(--grn-bg);
            color: var(--grn-tx);
        }

        .cw-header-content {
            flex: 1;
            min-width: 0;
        }

        .cw-title {
            font-size: 14.5px;
            font-weight: 600;
            color: var(--tx);
            line-height: 1.4;
            text-decoration: none;
            display: block;
            margin-bottom: 2px;
            transition: color .15s;
        }

        .cw-title:hover {
            color: var(--acc);
        }

        .cw-subtitle {
            font-size: 12px;
            color: var(--tm);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cw-subtitle .dot {
            font-size: 8px;
        }

        /* Card Menu */
        .cw-card-menu {
            position: relative;
            margin-left: auto;
        }

        .menu-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: transparent;
            color: var(--tm);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all .14s;
        }

        .menu-btn:hover {
            background: var(--bg-mid);
            color: var(--tx2);
        }

        .menu-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 4px;
            background: var(--bg);
            border-radius: var(--r1);
            box-shadow: var(--no);
            min-width: 140px;
            overflow: hidden;
            z-index: 10;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.65rem 0.85rem;
            font-size: 13px;
            color: var(--tx2);
            text-decoration: none;
            transition: background .12s;
        }

        .menu-item:hover {
            background: var(--bg-surf);
        }

        .menu-item .material-icons-outlined {
            font-size: 18px;
            color: var(--tm);
        }

        /* Card Body */
        .cw-card-body {
            padding: 1rem 1.25rem;
        }

        .cw-desc {
            font-size: 13px;
            color: var(--tx2);
            line-height: 1.5;
            margin-bottom: 0.85rem;
        }

        .cw-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: var(--tm);
        }

        .meta-item .material-icons-outlined {
            font-size: 16px;
        }

        .meta-item.overdue {
            color: var(--red-tx);
            font-weight: 600;
        }

        .overdue-label {
            padding: 2px 6px;
            background: var(--red-bg);
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        /* Teacher Stats */
        .cw-stats {
            display: flex;
            gap: 1.25rem;
            padding-top: 0.75rem;
            border-top: 1px solid var(--bg-surf);
        }

        .stat-item {
            font-size: 12px;
            color: var(--tm);
        }

        .stat-label {
            font-weight: 500;
        }

        /* Card Footer (Student Status) */
        .cw-card-footer {
            padding: 0.85rem 1.25rem;
            border-top: 1px solid var(--bg-surf);
            background: var(--bg-mid);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: var(--ni);
        }

        .status-badge .material-icons-outlined {
            font-size: 16px;
        }

        .status-assigned {
            background: var(--bg-surf);
            color: var(--tm);
        }

        .status-submitted {
            background: var(--grn-bg);
            color: var(--grn-tx);
        }

        .status-graded {
            background: var(--amb-bg);
            color: var(--amb-tx);
        }

        .status-missing {
            background: var(--red-bg);
            color: var(--red-tx);
        }

        /* ─── BUTTONS ──────────────────────────── */
        .neo-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.6rem 1.2rem;
            border-radius: var(--r1);
            background: var(--bg);
            box-shadow: var(--no-sm);
            border: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: var(--tx2);
            cursor: pointer;
            text-decoration: none;
            transition: all .15s;
        }

        .neo-btn:hover {
            box-shadow: var(--np);
            color: var(--acc);
        }

        .neo-btn .material-icons-outlined {
            font-size: 18px;
        }

        .neo-btn.btn-primary {
            background: var(--acc);
            color: var(--bg);
            box-shadow: var(--no);
        }

        .neo-btn.btn-primary:hover {
            background: var(--acc2);
            box-shadow: 5px 5px 12px #B39A88, -3px -3px 8px #FFFEF6;
        }

        /* ─── EMPTY STATE ──────────────────────── */
        .cw-empty {
            text-align: center;
            padding: 3.5rem 1.5rem;
            color: var(--tm);
            background: var(--bg);
            border-radius: var(--r2);
            box-shadow: var(--ni);
        }

        .cw-empty .material-icons-outlined {
            font-size: 56px;
            display: block;
            margin: 0 auto 0.85rem;
            opacity: .25;
        }

        .cw-empty-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--tx2);
            margin-bottom: 5px;
        }

        .cw-empty-sub {
            font-size: 12.5px;
        }

        /* ─── FILTER TRANSITIONS ──────────────── */
        .cw-card-item {
            transition: opacity 0.22s ease, transform 0.22s ease;
            transform-origin: top center;
        }

        .cw-card-item.is-hiding {
            opacity: 0;
            transform: scale(0.97);
            pointer-events: none;
        }

        .cw-card-item.is-hidden {
            display: none;
        }

        .cw-card-item.is-showing {
            animation: cwFadeIn 0.22s ease forwards;
        }

        @keyframes cwFadeIn {
            from { 
                opacity: 0; 
                transform: scale(0.97); 
            }
            to { 
                opacity: 1; 
                transform: scale(1); 
            }
        }
    </style>

    <div class="cw-page">
        <div class="cw-container">

            {{-- ─── HEADER ─── --}}
            <div class="cw-header">
                @if($classroom->isTeacherOrCoTeacher(auth()->user()))
                    <div class="cw-header-btns">
                        <a href="{{ route('classwork.create', ['classroom' => $classroom, 'type' => 'assignment']) }}"
                            class="neo-btn btn-primary">
                            <span class="material-icons-outlined">add</span>
                            Buat
                        </a>
                    </div>
                @endif
            </div>

            {{-- ─── LAYOUT: Sidebar + Main ─── --}}
            <div class="cw-layout">

                {{-- ═══ SIDEBAR (Right - Topics) ═══ --}}
                <aside class="cw-sidebar">
                    
                    {{-- All Topics --}}
                    <button onclick="filterTopic('all')" id="topic-btn-all"
                            class="topic-item is-active">
                        <span class="material-icons-outlined topic-icon">assignment</span>
                        <span class="topic-name">Semua Tugas</span>
                    </button>

                    @if($topics->count() > 0)
                    <div class="topic-divider"></div>
                    @endif

                    {{-- Topics List --}}
                    @foreach($topics as $topic)
                    <button onclick="filterTopic('{{ $topic->id }}')" id="topic-btn-{{ $topic->id }}"
                            class="topic-item">
                        <span class="material-icons-outlined topic-icon">folder</span>
                        <span class="topic-name">{{ $topic->name }}</span>
                    </button>
                    @endforeach

                    {{-- No Topic --}}
                    <button onclick="filterTopic('no_topic')" id="topic-btn-no_topic"
                            class="topic-item">
                        <span class="material-icons-outlined topic-icon">label_off</span>
                        <span class="topic-name">Tanpa Topik</span>
                    </button>

                </aside>

                {{-- ═══ MAIN CONTENT (Left - Classwork List) ═══ --}}
                <main class="cw-main" id="cw-main">

                    @forelse($classworks as $classwork)
                        @php
                            $typeVal = $classwork->type->value;
                            $accentClass = match ($typeVal) {
                                'quiz_assignment' => 'type-quiz',
                                'assignment' => 'type-assignment',
                                default => 'type-material',
                            };
                            $iconName = match ($typeVal) {
                                'quiz_assignment' => 'quiz',
                                'assignment' => 'assignment',
                                default => 'help_outline',
                            };
                            $topicKey = $classwork->topic_id ?? 'no_topic';
                        @endphp

                        <div class="cw-card cw-card-item"
                             data-topic="{{ $topicKey }}"
                             data-url="{{ route('classwork.show', [$classroom, $classwork]) }}"
                             onclick="navigateToClasswork(this)"
                             style="cursor: pointer;">

                            {{-- Card Header --}}
                            <div class="cw-card-header {{ $accentClass }}">
                                <div class="cw-icon">
                                    <span class="material-icons-outlined">{{ $iconName }}</span>
                                </div>
                                <div class="cw-header-content">
                                    <a href="{{ route('classwork.show', [$classroom, $classwork]) }}" 
                                       class="cw-title"
                                       onclick="event.stopPropagation()">{{ $classwork->title }}</a>
                                    <div class="cw-subtitle">
                                        <span>{{ $classwork->author->name }}</span>
                                        <span class="dot">•</span>
                                        <span>{{ $classwork->published_at ? $classwork->published_at->format('d M') : 'Draft' }}</span>
                                    </div>
                                </div>
                                @if($classroom->isTeacherOrCoTeacher(auth()->user()))
                                <div class="cw-card-menu" x-data="{ open: false }" @click.stop>
                                    <button @click="open = !open" class="menu-btn">
                                        <span class="material-icons-outlined">more_vert</span>
                                    </button>
                                    <div x-show="open" @click.outside="open = false" class="menu-dropdown">
                                        <a href="{{ route('classwork.show', [$classroom, $classwork]) }}" class="menu-item">
                                            <span class="material-icons-outlined">edit</span>
                                            Edit
                                        </a>
                                        <a href="{{ route('classwork.grading', [$classroom, $classwork]) }}" class="menu-item">
                                            <span class="material-icons-outlined">grading</span>
                                            Nilai
                                        </a>
                                    </div>
                                </div>
                                @endif
                            </div>

                            {{-- Card Body --}}
                            <div class="cw-card-body">
                                @if($classwork->description)
                                <p class="cw-desc">{{ Str::limit(strip_tags($classwork->description), 120) }}</p>
                                @endif

                                {{-- Meta Info --}}
                                <div class="cw-meta">
                                    @if($classwork->due_date)
                                    <div class="meta-item {{ $classwork->isOverdue() ? 'overdue' : '' }}">
                                        <span class="material-icons-outlined">event</span>
                                        <span>Tenggat: {{ $classwork->due_date->format('d M') }}</span>
                                        @if($classwork->isOverdue())
                                        <span class="overdue-label">Lewat</span>
                                        @endif
                                    </div>
                                    @endif

                                    @if($classwork->is_graded)
                                    <div class="meta-item">
                                        <span class="material-icons-outlined">grade</span>
                                        <span>{{ $classwork->points }} poin</span>
                                    </div>
                                    @endif
                                </div>

                                {{-- Teacher Stats --}}
                                @if($classroom->isTeacherOrCoTeacher(auth()->user()))
                                    @php
                                        $submitted = $classwork->submissions->where('status', \App\Enums\SubmissionStatus::TurnedIn)->count();
                                        $graded = $classwork->submissions->filter(fn($s) => $s->grade && $s->grade->points !== null)->count();
                                        $total = $classwork->submissions_count ?? 0;
                                    @endphp
                                    <div class="cw-stats">
                                        <div class="stat-item">
                                            <span class="stat-label">{{ $submitted }} dikumpulkan</span>
                                        </div>
                                        <div class="stat-item">
                                            <span class="stat-label">{{ $graded }} dinilai</span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Student Status --}}
                            @if($membership->isStudent())
                                @php
                                    $submission = $classwork->submissionFor(auth()->user());
                                @endphp
                                @if($submission)
                                <div class="cw-card-footer">
                                    @if($submission->isTurnedIn())
                                        <div class="status-badge status-submitted">
                                            <span class="material-icons-outlined">check_circle</span>
                                            <span>Dikumpulkan</span>
                                        </div>
                                    @elseif($submission->isReturned() && $submission->grade)
                                        <div class="status-badge status-graded">
                                            <span class="material-icons-outlined">grade</span>
                                            <span>{{ $submission->grade->points }} / {{ $classwork->points }}</span>
                                        </div>
                                    @elseif($classwork->isOverdue())
                                        <div class="status-badge status-missing">
                                            <span class="material-icons-outlined">error</span>
                                            <span>Belum dikumpulkan</span>
                                        </div>
                                    @else
                                        <div class="status-badge status-assigned">
                                            <span class="material-icons-outlined">assignment</span>
                                            <span>Ditugaskan</span>
                                        </div>
                                    @endif
                                </div>
                                @endif
                            @endif

                        </div>

                    @empty
                        <div class="cw-empty">
                            <span class="material-icons-outlined">assignment</span>
                            <p class="cw-empty-title">Belum ada tugas</p>
                            @if($classroom->isTeacherOrCoTeacher(auth()->user()))
                                <p class="cw-empty-sub">Klik tombol "Buat" untuk membuat tugas pertama</p>
                            @endif
                        </div>
                    @endforelse

                </main>

            </div>

        </div>
    </div>

    <script>
    (function () {
        let currentTopic = 'all';
        let animating    = false;

        function filterTopic(topic) {
            if (topic === currentTopic) return;
            if (animating) {
                console.log('Animation in progress, please wait...');
                return;
            }
            
            animating    = true;
            currentTopic = topic;

            // Update active state tombol sidebar
            document.querySelectorAll('.topic-item').forEach(btn => btn.classList.remove('is-active'));
            const activeBtn = document.getElementById('topic-btn-' + topic);
            if (activeBtn) activeBtn.classList.add('is-active');

            const cards = Array.from(document.querySelectorAll('.cw-card-item'));
            const toShow = cards.filter(c => topic === 'all' || c.dataset.topic === topic);
            const toHide = cards.filter(c => topic !== 'all' && c.dataset.topic !== topic);

            // Jika tidak ada yang perlu disembunyikan, langsung tampilkan
            if (toHide.length === 0) {
                toShow.forEach(c => {
                    c.classList.remove('is-hidden', 'is-hiding');
                    c.classList.add('is-showing');
                });
                
                // Tunggu animasi selesai
                setTimeout(() => {
                    toShow.forEach(c => c.classList.remove('is-showing'));
                    animating = false;
                }, 250);
                return;
            }

            // Step 1: fade out yang harus disembunyikan
            toHide.forEach(c => c.classList.add('is-hiding'));

            // Step 2: Tunggu fade out selesai (220ms), baru fade in
            setTimeout(() => {
                // Sembunyikan semua yang fade out
                toHide.forEach(c => {
                    c.classList.add('is-hidden');
                    c.classList.remove('is-hiding');
                });

                // Tampilkan yang baru
                toShow.forEach(s => {
                    s.classList.remove('is-hidden', 'is-hiding');
                    s.classList.add('is-showing');
                });

                // Tunggu animasi fade in selesai
                setTimeout(() => {
                    toShow.forEach(s => s.classList.remove('is-showing'));
                    animating = false;
                }, 250);
            }, 240);
        }

        // Expose globally untuk onclick
        window.filterTopic = filterTopic;
    })();

    // Navigate to classwork without page refresh
    function navigateToClasswork(element) {
        const url = element.dataset.url;
        
        // Show loading bar
        const loader = document.createElement('div');
        loader.id = 'page-loader';
        loader.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, var(--acc), var(--acc2));
            z-index: 9999;
            transition: width 0.3s ease;
            box-shadow: 0 0 8px var(--acc);
        `;
        document.body.appendChild(loader);
        
        setTimeout(() => loader.style.width = '70%', 10);

        // Fetch content via AJAX
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
        .then(response => {
            loader.style.width = '90%';
            return response.text();
        })
        .then(html => {
            // Parse the HTML response
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Extract the main content (cwd-page)
            const newContent = doc.querySelector('.cwd-page');
            
            // Extract styles from the new page
            const newStyles = doc.querySelectorAll('style');
            
            if (newContent) {
                // Get current page container
                const currentPage = document.querySelector('.cw-page');
                
                // Fade out current content
                currentPage.style.transition = 'opacity 0.2s ease';
                currentPage.style.opacity = '0';
                
                setTimeout(() => {
                    // Remove old page-specific styles
                    document.querySelectorAll('style[data-page-style]').forEach(s => s.remove());
                    
                    // Add new styles
                    newStyles.forEach(style => {
                        const newStyle = document.createElement('style');
                        newStyle.textContent = style.textContent;
                        newStyle.setAttribute('data-page-style', 'true');
                        document.head.appendChild(newStyle);
                    });
                    
                    // Replace content
                    currentPage.replaceWith(newContent);
                    
                    // Update URL without refresh
                    window.history.pushState({}, '', url);
                    
                    // Update page title
                    const newTitle = doc.querySelector('title')?.textContent;
                    if (newTitle) document.title = newTitle;
                    
                    // Fade in new content
                    newContent.style.opacity = '0';
                    newContent.style.transition = 'opacity 0.3s ease';
                    setTimeout(() => newContent.style.opacity = '1', 10);
                    
                    // Execute scripts in the new content
                    const scripts = doc.querySelectorAll('script:not([src])');
                    scripts.forEach(script => {
                        const newScript = document.createElement('script');
                        newScript.textContent = script.textContent;
                        document.body.appendChild(newScript);
                    });
                    
                    // Complete loading bar
                    loader.style.width = '100%';
                    setTimeout(() => loader.remove(), 300);
                    
                    // Scroll to top
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }, 200);
            } else {
                // Fallback: normal navigation
                window.location.href = url;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            loader.remove();
            // Fallback: normal navigation
            window.location.href = url;
        });
    }

    // Handle back button
    window.addEventListener('popstate', function(e) {
        window.location.reload();
    });
    </script>

</x-layouts.app>