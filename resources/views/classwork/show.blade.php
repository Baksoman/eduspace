<x-layouts.app :title="$classwork->title . ' - ' . $classroom->name" :classroom="$classroom">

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
            --blu-bg: #D5E5F0;
            --blu-tx: #1A3A4A;
        }

        .cwd-page {
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--tx);
            min-height: 100vh;
            padding: 2rem 2.5rem;
        }

        .cwd-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        /* ─── BACK BUTTON ───────────────────── */
        .cwd-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1rem;
            background: var(--bg);
            border-radius: var(--r1);
            box-shadow: var(--no-sm);
            color: var(--tx2);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 2rem;
            transition: all .15s;
        }

        .cwd-back:hover {
            box-shadow: var(--np);
            color: var(--acc);
        }

        .cwd-back .material-icons-outlined {
            font-size: 18px;
        }

        /* ─── LAYOUT ────────────────────────── */
        .cwd-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 380px;
            gap: 2rem;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .cwd-layout {
                grid-template-columns: 1fr;
            }

            .cwd-sidebar {
                order: -1;
            }
        }

        /* ═══ MAIN CONTENT ═══ */
        .cwd-main {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        /* ─── CARD BASE ─────────────────────── */
        .cwd-card {
            background: var(--bg);
            border-radius: var(--r2);
            box-shadow: var(--no);
            overflow: hidden;
        }

        /* ─── HEADER CARD ───────────────────── */
        .cwd-header-card {
            border-left: 4px solid var(--acc);
        }

        .cwd-header-top {
            padding: 1.5rem;
            border-bottom: 1px solid var(--bg-surf);
        }

        .cwd-header-content {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .cwd-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            box-shadow: var(--ni);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: var(--bg-surf);
            color: var(--acc);
        }

        .cwd-icon .material-icons-outlined {
            font-size: 24px;
        }

        .cwd-header-text {
            flex: 1;
        }

        .cwd-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--tx);
            line-height: 1.3;
            margin-bottom: 4px;
        }

        .cwd-author {
            font-size: 13px;
            color: var(--tm);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cwd-author .dot {
            font-size: 8px;
        }

        .cwd-header-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1.25rem;
            padding: 1rem 1.5rem;
            background: var(--bg-mid);
        }

        .cwd-meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--tx2);
            font-weight: 500;
        }

        .cwd-meta-item .material-icons-outlined {
            font-size: 18px;
            color: var(--tm);
        }

        .cwd-meta-item.overdue {
            color: var(--red-tx);
            font-weight: 600;
        }

        .cwd-points {
            padding: 3px 10px;
            background: var(--amb-bg);
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            color: var(--amb-tx);
        }

        /* ─── INSTRUCTION CARD ──────────────── */
        .cwd-section-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--tx);
            margin-bottom: 1rem;
            padding: 1.25rem 1.5rem 0;
        }

        .cwd-content {
            padding: 0 1.5rem 1.5rem;
            font-size: 14px;
            line-height: 1.7;
            color: var(--tx2);
        }

        /* ─── ATTACHMENTS ───────────────────── */
        .cwd-attachments {
            padding: 0 1.5rem 1.5rem;
        }

        .cwd-attach-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            background: var(--bg-mid);
            border-radius: var(--r1);
            margin-bottom: 0.5rem;
            text-decoration: none;
            color: var(--tx2);
            transition: all .15s;
        }

        .cwd-attach-item:hover {
            background: var(--bg-surf);
            box-shadow: var(--ni);
        }

        .cwd-attach-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--bg);
            box-shadow: var(--no-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--acc);
        }

        .cwd-attach-icon .material-icons-outlined {
            font-size: 20px;
        }

        .cwd-attach-name {
            flex: 1;
            font-size: 13px;
            font-weight: 500;
        }

        /* ═══ SIDEBAR ═══ */
        .cwd-sidebar {
            position: sticky;
            top: 5.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        /* ─── SUBMISSION CARD ───────────────── */
        .cwd-submission {
            padding: 1.5rem;
        }

        .cwd-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: var(--ni);
            margin-bottom: 1rem;
        }

        .cwd-status-badge .material-icons-outlined {
            font-size: 16px;
        }

        .status-turned-in {
            background: var(--grn-bg);
            color: var(--grn-tx);
        }

        .status-graded {
            background: var(--amb-bg);
            color: var(--amb-tx);
        }

        .status-assigned {
            background: var(--bg-surf);
            color: var(--tm);
        }

        .status-missing {
            background: var(--red-bg);
            color: var(--red-tx);
        }

        .cwd-grade-box {
            background: var(--grn-bg);
            border-radius: var(--r1);
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .cwd-grade-score {
            font-size: 18px;
            font-weight: 700;
            color: var(--grn-tx);
            margin-bottom: 4px;
        }

        .cwd-grade-feedback {
            font-size: 12px;
            color: var(--grn-tx);
            opacity: 0.9;
        }

        .cwd-upload-area {
            border: 2px dashed var(--bg-surf);
            border-radius: var(--r1);
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 1rem;
            background: var(--bg-mid);
            transition: all 0.2s ease;
        }

        .cwd-upload-area:hover {
            border-color: var(--acc);
            background: var(--bg-surf);
        }

        .cwd-upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            color: var(--tm);
        }

        .cwd-upload-label .material-icons-outlined {
            font-size: 32px;
            color: var(--acc);
        }

        .cwd-upload-text {
            font-size: 13px;
            font-weight: 500;
        }

        input[type="file"] {
            display: none;
        }

        /* ─── BUTTONS ───────────────────────── */
        .neo-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0.7rem 1.4rem;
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
            width: 100%;
        }

        .neo-btn:hover {
            box-shadow: var(--np);
            color: var(--acc);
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

        .neo-btn.btn-secondary {
            background: var(--bg-mid);
            box-shadow: var(--ni);
        }

        .neo-btn .material-icons-outlined {
            font-size: 18px;
        }

        /* ═══ DISCUSSION SECTION WRAPPER ═══ */
        .cwd-discussion {
            padding: 1.5rem;
        }

        .cwd-discussion-header {
            margin-bottom: 1.5rem;
        }

        .cwd-comment-form-wrapper {
            margin-bottom: 2rem;
            background: var(--bg-mid);
            border-radius: var(--r1);
            padding: 1rem;
            box-shadow: var(--ni);
        }

        .cwd-comment-textarea {
            width: 100%;
            min-height: 80px;
            padding: 1rem;
            border: none;
            border-radius: var(--r1);
            background: var(--bg);
            box-shadow: var(--ni);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--tx);
            resize: vertical;
            margin-bottom: 0.75rem;
        }

        .cwd-comment-textarea:focus {
            outline: none;
            box-shadow: var(--np);
        }

        .cwd-comment-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.5rem;
        }

        .cwd-comment-threads {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .cwd-empty-comments {
            text-align: center;
            padding: 2rem;
            color: var(--tm);
        }

        .cwd-empty-comments .material-icons-outlined {
            font-size: 48px;
            opacity: 0.3;
            margin-bottom: 0.5rem;
        }

        /* ═══ MODAL ═══ */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(46, 32, 24, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .modal-overlay.show {
            opacity: 1;
        }

        .modal-content {
            background: var(--bg);
            border-radius: var(--r2);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            padding: 2rem;
            max-width: 400px;
            width: 90%;
            transform: scale(0.9);
            transition: transform 0.2s ease;
        }

        .modal-overlay.show .modal-content {
            transform: scale(1);
        }

        .modal-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--tx);
            margin-bottom: 0.75rem;
        }

        .modal-text {
            font-size: 14px;
            color: var(--tx2);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .modal-actions {
            display: flex;
            gap: 0.75rem;
            justify-content: flex-end;
        }

        /* ═══ FILE PREVIEW ═══ */
        .file-preview-item {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            padding-right: 2.75rem;
            background: var(--bg);
            border-radius: var(--r1);
            box-shadow: var(--no-sm);
            margin-bottom: 0.5rem;
        }

        .file-preview-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--grn-bg);
            color: var(--grn-tx);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .file-preview-info {
            flex: 1;
            min-width: 0;
            overflow: hidden;
        }

        .file-preview-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--tx);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }

        .file-preview-size {
            font-size: 11px;
            color: var(--tm);
        }

        .file-delete-btn {
            position: absolute;
            right: 8px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            background: var(--bg-surf);
            color: var(--tm);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all .15s;
            box-shadow: var(--no-sm);
            flex-shrink: 0;
        }

        .file-delete-btn:hover {
            background: var(--red-bg);
            color: var(--red-tx);
            box-shadow: var(--np);
        }

        .file-delete-btn:active {
            background: var(--bg-deep);
            color: var(--acc);
            box-shadow: var(--ni);
        }

        .file-delete-btn .material-icons-outlined {
            font-size: 16px;
        }
    </style>

    <div class="cwd-page">
        <div class="cwd-container">

            {{-- Back Button --}}
            <a href="{{ route('classroom.classwork', $classroom) }}" class="cwd-back"
                onclick="navigateBack(event, this.href)">
                <span class="material-icons-outlined">arrow_back</span>
                <span>Kembali ke Tugas</span>
            </a>

            {{-- Layout: Main + Sidebar --}}
            <div class="cwd-layout">

                {{-- ═══ MAIN CONTENT ═══ --}}
                <div class="cwd-main">

                    {{-- Header Card --}}
                    <div class="cwd-card cwd-header-card">
                        <div class="cwd-header-top">
                            <div class="cwd-header-content">
                                <div class="cwd-icon">
                                    <span class="material-icons-outlined">
                                        {{ $classwork->type->value === 'quiz_assignment' ? 'quiz' : 'assignment' }}
                                    </span>
                                </div>
                                <div class="cwd-header-text">
                                    <h1 class="cwd-title">{{ $classwork->title }}</h1>
                                    <div class="cwd-author">
                                        <span>{{ $classwork->author->name }}</span>
                                        <span class="dot">•</span>
                                        <span>{{ $classwork->published_at?->format('d M Y') ?? 'Draft' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="cwd-header-meta">
                            @if ($classwork->is_graded)
                                <div class="cwd-meta-item">
                                    <span class="cwd-points">{{ $classwork->points }} poin</span>
                                </div>
                            @endif

                            @if ($classwork->due_date)
                                <div class="cwd-meta-item {{ $classwork->isOverdue() ? 'overdue' : '' }}">
                                    <span class="material-icons-outlined">event</span>
                                    <span>Tenggat: {{ $classwork->due_date->format('d M Y, H:i') }}</span>
                                </div>
                            @endif

                            @if ($classwork->topic)
                                <div class="cwd-meta-item">
                                    <span class="material-icons-outlined">folder</span>
                                    <span>{{ $classwork->topic->name }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Instruction Card --}}
                    @if ($classwork->description)
                        <div class="cwd-card">
                            <h2 class="cwd-section-title">Instruksi</h2>
                            <div class="cwd-content">
                                {!! nl2br(e($classwork->description)) !!}
                            </div>
                        </div>
                    @endif

                    {{-- Attachments --}}
                    @if ($classwork->attachments->count() > 0)
                        <div class="cwd-card">
                            <h2 class="cwd-section-title">Lampiran</h2>
                            <div class="cwd-attachments">
                                @foreach ($classwork->attachments as $attachment)
                                    <a href="{{ $attachment->url }}" target="_blank" class="cwd-attach-item">
                                        <div class="cwd-attach-icon">
                                            <span class="material-icons-outlined">attachment</span>
                                        </div>
                                        <span class="cwd-attach-name">{{ $attachment->title ?? 'File' }}</span>
                                        <span class="material-icons-outlined"
                                            style="color: var(--tm); font-size: 18px;">open_in_new</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Discussion Section --}}
                    <div class="cwd-card">
                        <h2 class="cwd-section-title">Diskusi Kelas</h2>
                        <div class="cwd-discussion">

                            {{-- Comment Form --}}
                            <div class="cwd-comment-form-wrapper">
                                <form id="classwork-comment-form" method="POST"
                                    action="{{ route('classroom.comments.store', $classroom) }}">
                                    @csrf
                                    <input type="hidden" name="commentable_type" value="classworks">
                                    <input type="hidden" name="commentable_id" value="{{ $classwork->id }}">
                                    <input type="hidden" name="is_private" value="0">
                                    <textarea name="content" id="classwork-comment-textarea"
                                        class="cwd-comment-textarea" placeholder="Tambahkan komentar kelas..."
                                        required></textarea>
                                    <div class="cwd-comment-actions">
                                        <button type="submit" id="classwork-comment-submit" class="neo-btn btn-primary"
                                            style="width: auto;">
                                            <span class="submit-text flex items-center gap-1">
                                                <span class="material-icons-outlined">send</span>
                                                Kirim
                                            </span>
                                            <span class="submit-loading flex items-center gap-1" style="display: none;">
                                                <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                                    fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                    </path>
                                                </svg>
                                                <span>Mengirim...</span>
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <script>
                                (function () {
                                    const form = document.getElementById('classwork-comment-form');
                                    if (form && !form.dataset.initialized) {
                                        form.dataset.initialized = 'true';

                                        console.log('Form initialized, action:', form.action);

                                        form.addEventListener('submit', function (e) {
                                            e.preventDefault();

                                            const submitBtn = document.getElementById('classwork-comment-submit');
                                            const textarea = document.getElementById('classwork-comment-textarea');
                                            const submitText = submitBtn.querySelector('.submit-text');
                                            const submitLoading = submitBtn.querySelector('.submit-loading');

                                            if (submitBtn.disabled) return;

                                            // Bangun FormData manual agar pasti semua field ter-include
                                            const formData = new FormData();
                                            formData.append('_token', form.querySelector('[name="_token"]').value);
                                            formData.append('commentable_type', form.querySelector('[name="commentable_type"]').value);
                                            formData.append('commentable_id', form.querySelector('[name="commentable_id"]').value);
                                            formData.append('is_private', form.querySelector('[name="is_private"]').value);
                                            formData.append('content', textarea.value.trim());

                                            if (!formData.get('content')) {
                                                alert('Komentar tidak boleh kosong');
                                                return;
                                            }

                                            // Show loading
                                            submitBtn.disabled = true;
                                            textarea.disabled = true;
                                            submitText.style.display = 'none';
                                            submitLoading.style.display = 'flex';

                                            fetch(form.action, {
                                                method: 'POST',
                                                body: formData,
                                                headers: {
                                                    'Accept': 'application/json',
                                                    'X-Requested-With': 'XMLHttpRequest'
                                                }
                                            })
                                                .then(res => {
                                                    if (!res.ok) {
                                                        return res.text().then(text => {
                                                            throw new Error('Server error: ' + res.status);
                                                        });
                                                    }
                                                    return res.json();
                                                })
                                                .then(data => {
                                                    if (data.success) {
                                                        const container = document.querySelector('.cwd-comment-threads');
                                                        if (container) {
                                                            container.insertAdjacentHTML('afterbegin', data.html);
                                                            textarea.value = '';
                                                            const emptyState = document.querySelector('.cwd-empty-comments');
                                                            if (emptyState) emptyState.remove();
                                                        }
                                                    }
                                                })
                                                .catch(err => {
                                                    alert('Gagal mengirim komentar: ' + err.message);
                                                })
                                                .finally(() => {
                                                    submitBtn.disabled = false;
                                                    textarea.disabled = false;
                                                    submitText.style.display = 'flex';
                                                    submitLoading.style.display = 'none';
                                                });
                                        });
                                    }
                                })();
                            </script>

                            {{-- Comments List --}}
                            <div class="cwd-comment-threads">
                                @if ($comments && $comments->count() > 0)
                                    @foreach ($comments as $comment)
                                        <x-comments.thread :comment="$comment" :classroom="$classroom" />
                                    @endforeach
                                @else
                                    <div class="cwd-empty-comments">
                                        <span class="material-icons-outlined">chat_bubble_outline</span>
                                        <p style="font-size: 13px; color: var(--tm);">Belum ada diskusi. Jadilah yang
                                            pertama berkomentar!</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>

                {{-- ═══ SIDEBAR ═══ --}}
                <div class="cwd-sidebar">

                    @if ($membership->isStudent() && isset($submission))
                        {{-- Student Submission Card --}}
                        <div class="cwd-card">
                            <div class="cwd-submission">
                                <h3 class="cwd-section-title" style="padding: 0; margin-bottom: 1rem;">Pekerjaan Anda
                                </h3>

                                {{-- Status Badge --}}
                                @if ($submission->isTurnedIn())
                                    <div class="cwd-status-badge status-turned-in">
                                        <span class="material-icons-outlined">check_circle</span>
                                        <span>Dikumpulkan</span>
                                    </div>
                                @elseif($submission->isReturned() && $submission->grade)
                                    <div class="cwd-status-badge status-graded">
                                        <span class="material-icons-outlined">grade</span>
                                        <span>Dinilai</span>
                                    </div>
                                @elseif($classwork->isOverdue())
                                    <div class="cwd-status-badge status-missing">
                                        <span class="material-icons-outlined">error</span>
                                        <span>Belum Dikumpulkan</span>
                                    </div>
                                @else
                                    <div class="cwd-status-badge status-assigned">
                                        <span class="material-icons-outlined">assignment</span>
                                        <span>Ditugaskan</span>
                                    </div>
                                @endif

                                {{-- Grade Display --}}
                                @if ($submission->grade && $submission->grade->points !== null)
                                    <div class="cwd-grade-box">
                                        <div class="cwd-grade-score">
                                            {{ $submission->grade->points }} / {{ $classwork->points }}
                                        </div>
                                        @if ($submission->grade->feedback)
                                            <p class="cwd-grade-feedback">{{ $submission->grade->feedback }}</p>
                                        @endif
                                    </div>
                                @endif

                                {{-- Upload Section --}}
                                @if (!$submission->isReturned())
                                    <form id="submission-form" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <div id="upload-section"
                                            style="display: {{ $submission->isTurnedIn() ? 'none' : 'block' }}">
                                            <div class="cwd-upload-area" id="upload-drop-zone">
                                                <label class="cwd-upload-label" for="file-upload">
                                                    <span class="material-icons-outlined">cloud_upload</span>
                                                    <span class="cwd-upload-text">Upload File atau Drag & Drop di sini</span>
                                                    <input id="file-upload" type="file" name="files[]" multiple
                                                        onchange="handleFileUpload(this)">
                                                </label>
                                            </div>
                                        </div>

                                        <div id="upload-preview" style="margin-bottom: 1rem;"></div>

                                        <div id="submitted-files"
                                            style="margin-bottom: 1rem; display: {{ $submission->isTurnedIn() ? 'block' : 'none' }}">
                                            @foreach($submission->attachments as $attachment)
                                                <div class="file-preview-item" data-attachment-id="{{ $attachment->id }}">
                                                    <div class="file-preview-icon">
                                                        <span class="material-icons-outlined"
                                                            style="font-size: 20px;">description</span>
                                                    </div>
                                                    <div class="file-preview-info">
                                                        <a href="{{ $attachment->url }}" target="_blank"
                                                            onclick="event.stopPropagation();"
                                                            style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 0.4rem; min-width: 0;">
                                                            <span class="file-preview-name">{{ $attachment->title }}</span>
                                                            <span class="material-icons-outlined"
                                                                style="color: var(--tm); font-size: 15px; flex-shrink: 0;">open_in_new</span>
                                                        </a>
                                                        <div class="file-preview-size">Uploaded</div>
                                                    </div>
                                                    <button type="button" class="file-delete-btn"
                                                        onclick="event.stopPropagation(); showDeleteFileModal('{{ $attachment->id }}')"
                                                        style="display: none;">
                                                        <span class="material-icons-outlined">delete</span>
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>

                                        {{-- Container untuk file baru yang diupload saat mode edit --}}
                                        <div id="edit-upload-preview" style="margin-bottom: 1rem;"></div>

                                        <div id="button-container">
                                            @if (!$submission->isTurnedIn())
                                                <button type="button" onclick="showTurnInModal()" class="neo-btn btn-primary">
                                                    <span class="material-icons-outlined">check</span>
                                                    Kumpulkan
                                                </button>
                                            @else
                                                <button type="button" onclick="toggleEditMode()" id="edit-btn" class="neo-btn"
                                                    style="margin-bottom: 0.5rem;">
                                                    <span class="material-icons-outlined">edit</span>
                                                    Edit Pengumpulan
                                                </button>
                                                <button type="button" onclick="showUnsubmitModal()" id="unsubmit-btn" class="neo-btn btn-secondary">
                                                    <span class="material-icons-outlined">undo</span>
                                                    Batalkan Pengumpulan
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($membership->isTeacherOrCoTeacher())
                        {{-- Teacher Actions Card --}}
                        <div class="cwd-card">
                            <div class="cwd-submission">
                                <h3 class="cwd-section-title" style="padding: 0; margin-bottom: 1rem;">Aksi Guru</h3>

                                <a href="{{ route('classwork.grading', [$classroom, $classwork]) }}"
                                    class="neo-btn btn-primary">
                                    <span class="material-icons-outlined">grading</span>
                                    Nilai Submissions
                                </a>
                            </div>
                        </div>
                    @endif

                </div>

            </div>

        </div>
    </div>

    <script>
        // Navigate back without page refresh
        function navigateBack(event, url) {
            event.preventDefault();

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

                    // Extract the main content (cw-page)
                    const newContent = doc.querySelector('.cw-page');

                    // Extract styles from the new page
                    const newStyles = doc.querySelectorAll('style');

                    if (newContent) {
                        // Get current page container
                        const currentPage = document.querySelector('.cwd-page');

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
                            window.scrollTo({
                                top: 0,
                                behavior: 'smooth'
                            });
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

        @if (isset($submission))
                // Initialize drag & drop
                (function () {
                    const dropZone = document.getElementById('upload-drop-zone');
                    const fileInput = document.getElementById('file-upload');

                    if (dropZone) {
                        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                            dropZone.addEventListener(eventName, preventDefaults, false);
                        });

                        function preventDefaults(e) {
                            e.preventDefault();
                            e.stopPropagation();
                        }

                        ['dragenter', 'dragover'].forEach(eventName => {
                            dropZone.addEventListener(eventName, () => {
                                dropZone.style.borderColor = 'var(--acc)';
                                dropZone.style.background = 'var(--bg-surf)';
                            });
                        });

                        ['dragleave', 'drop'].forEach(eventName => {
                            dropZone.addEventListener(eventName, () => {
                                dropZone.style.borderColor = 'var(--bg-surf)';
                                dropZone.style.background = 'var(--bg-mid)';
                            });
                        });

                        dropZone.addEventListener('drop', (e) => {
                            const dt = e.dataTransfer;
                            const files = dt.files;
                            fileInput.files = files;
                            handleFileUpload(fileInput);
                        });
                    }
                })();

            // Track attachment IDs that were uploaded during the current edit session
            // so they can be deleted server-side if the user cancels.
            let _editSessionAttachmentIds = [];
            let _isEditMode = false;

            // Toggle edit mode
            function toggleEditMode() {
                const uploadSection = document.getElementById('upload-section');
                const submittedFiles = document.getElementById('submitted-files');
                const editBtn = document.getElementById('edit-btn');
                const unsubmitBtn = document.getElementById('unsubmit-btn');
                const deleteButtons = document.querySelectorAll('#submitted-files .file-delete-btn');
                const editUploadPreview = document.getElementById('edit-upload-preview');
                const dropZone = document.getElementById('upload-drop-zone');
                const fileInput = document.getElementById('file-upload');

                if (!_isEditMode) {
                    // ── Masuk ke mode edit ──────────────────────────
                    _isEditMode = true;
                    _editSessionAttachmentIds = [];

                    uploadSection.style.display = 'block';
                    submittedFiles.style.display = 'block';
                    deleteButtons.forEach(btn => btn.style.display = 'flex');

                    // Reset drop zone agar siap upload lagi
                    if (dropZone) dropZone.style.display = 'block';
                    if (fileInput) fileInput.value = '';
                    editUploadPreview.innerHTML = '';

                    // Tombol "Batal Edit"
                    editBtn.innerHTML = '<span class="material-icons-outlined">close</span> Batal Edit';
                    editBtn.onclick = cancelEditMode;

                    // Tombol "Simpan Edit" (menggantikan "Batalkan Pengumpulan")
                    unsubmitBtn.innerHTML = '<span class="material-icons-outlined">save</span> Simpan Edit';
                    unsubmitBtn.className = 'neo-btn btn-primary';
                    unsubmitBtn.onclick = saveEditMode;
                } else {
                    cancelEditMode();
                }
            }

            // Batal edit: hapus file yang diupload selama sesi ini, lalu reset UI
            function cancelEditMode() {
                _isEditMode = false;

                const uploadSection = document.getElementById('upload-section');
                const submittedFiles = document.getElementById('submitted-files');
                const editBtn = document.getElementById('edit-btn');
                const unsubmitBtn = document.getElementById('unsubmit-btn');
                const deleteButtons = document.querySelectorAll('#submitted-files .file-delete-btn');
                const editUploadPreview = document.getElementById('edit-upload-preview');

                // Hapus semua attachment yang diupload selama sesi edit ini dari server
                const idsToDelete = [..._editSessionAttachmentIds];
                _editSessionAttachmentIds = [];

                idsToDelete.forEach(attachmentId => {
                    fetch('{{ route("attachments.destroy", ["classroom" => $classroom, "attachment" => "__ID__"]) }}'.replace('__ID__', attachmentId), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ _method: 'DELETE' })
                    }).catch(err => console.error('Gagal menghapus attachment edit:', err));

                    // Hapus elemen preview dari DOM juga
                    const el = document.querySelector(`[data-attachment-id="${attachmentId}"]`);
                    if (el) el.remove();
                });

                // Bersihkan preview area file baru
                editUploadPreview.innerHTML = '';

                // Sembunyikan upload section & tombol delete
                uploadSection.style.display = 'none';
                submittedFiles.style.display = 'block';
                deleteButtons.forEach(btn => btn.style.display = 'none');

                // Kembalikan tombol ke kondisi semula
                editBtn.innerHTML = '<span class="material-icons-outlined">edit</span> Edit Pengumpulan';
                editBtn.onclick = toggleEditMode;

                unsubmitBtn.innerHTML = '<span class="material-icons-outlined">undo</span> Batalkan Pengumpulan';
                unsubmitBtn.className = 'neo-btn btn-secondary';
                unsubmitBtn.onclick = showUnsubmitModal;
            }

            // Simpan edit: cukup keluar dari mode edit tanpa rollback
            function saveEditMode() {
                _isEditMode = false;
                _editSessionAttachmentIds = [];

                const uploadSection = document.getElementById('upload-section');
                const submittedFiles = document.getElementById('submitted-files');
                const editBtn = document.getElementById('edit-btn');
                const unsubmitBtn = document.getElementById('unsubmit-btn');
                const deleteButtons = document.querySelectorAll('#submitted-files .file-delete-btn');
                const editUploadPreview = document.getElementById('edit-upload-preview');

                // Pindahkan file baru dari edit-upload-preview ke submitted-files
                const newItems = editUploadPreview.querySelectorAll('.file-preview-item');
                newItems.forEach(item => {
                    // Pastikan tombol delete tersembunyi setelah keluar mode edit
                    const delBtn = item.querySelector('.file-delete-btn');
                    if (delBtn) delBtn.style.display = 'none';
                    submittedFiles.appendChild(item);
                });
                editUploadPreview.innerHTML = '';

                // Reset UI
                uploadSection.style.display = 'none';
                submittedFiles.style.display = 'block';
                deleteButtons.forEach(btn => btn.style.display = 'none');

                editBtn.innerHTML = '<span class="material-icons-outlined">edit</span> Edit Pengumpulan';
                editBtn.onclick = toggleEditMode;

                unsubmitBtn.innerHTML = '<span class="material-icons-outlined">undo</span> Batalkan Pengumpulan';
                unsubmitBtn.className = 'neo-btn btn-secondary';
                unsubmitBtn.onclick = showUnsubmitModal;
            }

            // Handle file upload with preview
            // Saat mode edit aktif, file preview masuk ke #edit-upload-preview,
            // bukan #upload-preview, dan attachment ID dicatat ke _editSessionAttachmentIds.
            function handleFileUpload(input) {
                if (input.files.length === 0) return;

                const formData = new FormData();
                for (let i = 0; i < input.files.length; i++) {
                    formData.append('files[]', input.files[i]);
                }
                formData.append('_token', '{{ csrf_token() }}');

                const dropZone = document.getElementById('upload-drop-zone');
                // Pilih container preview sesuai mode
                const preview = _isEditMode
                    ? document.getElementById('edit-upload-preview')
                    : document.getElementById('upload-preview');

                // Sembunyikan drop zone saat ada file dipilih (hanya jika bukan mode edit)
                if (!_isEditMode) {
                    dropZone.style.display = 'none';
                }

                // Render preview sementara
                Array.from(input.files).forEach(file => {
                    const item = document.createElement('div');
                    item.className = 'file-preview-item';
                    item.dataset.pending = 'true'; // tandai sebagai belum punya ID server
                    item.innerHTML = `
                            <div class="file-preview-icon">
                                <span class="material-icons-outlined" style="font-size: 20px;">description</span>
                            </div>
                            <div class="file-preview-info">
                                <div class="file-preview-name">${file.name}</div>
                                <div class="file-preview-size">${(file.size / 1024).toFixed(2)} KB</div>
                            </div>
                        `;
                    preview.appendChild(item);
                });

                // Upload ke server
                fetch('{{ route('classwork.submissions.attachments', [$classroom, $classwork, $submission]) }}', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) throw new Error('Upload failed');

                        input.value = '';

                        // Jika server mengembalikan attachment IDs dan kita sedang mode edit,
                        // catat ID-nya agar bisa di-rollback saat batal edit.
                        if (_isEditMode && data.attachments && Array.isArray(data.attachments)) {
                            data.attachments.forEach((att, idx) => {
                                _editSessionAttachmentIds.push(att.id);

                                // Update elemen preview: ganti data-pending dengan data-attachment-id
                                // agar tombol delete berfungsi dengan benar.
                                const pendingItems = preview.querySelectorAll('[data-pending="true"]');
                                if (pendingItems[idx]) {
                                    pendingItems[idx].removeAttribute('data-pending');
                                    pendingItems[idx].dataset.attachmentId = att.id;

                                    // Tambahkan tombol delete yang langsung terlihat (mode edit aktif)
                                    const deleteBtn = document.createElement('button');
                                    deleteBtn.type = 'button';
                                    deleteBtn.className = 'file-delete-btn';
                                    deleteBtn.style.display = 'flex';
                                    deleteBtn.onclick = (e) => {
                                        e.stopPropagation();
                                        showDeleteFileModal(att.id);
                                    };
                                    deleteBtn.innerHTML = '<span class="material-icons-outlined">delete</span>';
                                    pendingItems[idx].appendChild(deleteBtn);
                                }
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        if (!_isEditMode) {
                            dropZone.style.display = 'block';
                            preview.innerHTML = '<p style="color: var(--red-tx); font-size: 13px;">Gagal mengupload file</p>';
                        } else {
                            // Hapus item pending dari preview
                            preview.querySelectorAll('[data-pending="true"]').forEach(el => el.remove());
                        }
                    });
            }

            // Modal functions
            function showTurnInModal() {
                const modal = document.createElement('div');
                modal.className = 'modal-overlay';
                modal.innerHTML = `
                        <div class="modal-content">
                            <h3 class="modal-title">Kumpulkan Tugas?</h3>
                            <p class="modal-text">Setelah dikumpulkan, Anda tidak bisa mengedit pekerjaan ini kecuali guru mengembalikannya.</p>
                            <div class="modal-actions">
                                <button onclick="closeModal()" class="neo-btn" style="width: auto;">Batal</button>
                                <button onclick="confirmTurnIn()" class="neo-btn btn-primary" style="width: auto;">Kumpulkan</button>
                            </div>
                        </div>
                    `;
                document.body.appendChild(modal);
                setTimeout(() => modal.classList.add('show'), 10);

                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
                document.addEventListener('keydown', handleEscKey);
            }

            function showUnsubmitModal() {
                const modal = document.createElement('div');
                modal.className = 'modal-overlay';
                modal.innerHTML = `
                        <div class="modal-content">
                            <h3 class="modal-title">Batalkan Pengumpulan?</h3>
                            <p class="modal-text">Tugas akan dikembalikan ke status belum dikumpulkan.</p>
                            <div class="modal-actions">
                                <button onclick="closeModal()" class="neo-btn" style="width: auto;">Batal</button>
                                <button onclick="confirmUnsubmit()" class="neo-btn btn-primary" style="width: auto;">Ya, Batalkan</button>
                            </div>
                        </div>
                    `;
                document.body.appendChild(modal);
                setTimeout(() => modal.classList.add('show'), 10);

                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
                document.addEventListener('keydown', handleEscKey);
            }

            function showDeleteFileModal(attachmentId) {
                const modal = document.createElement('div');
                modal.className = 'modal-overlay';
                modal.innerHTML = `
                        <div class="modal-content">
                            <h3 class="modal-title">Hapus File?</h3>
                            <p class="modal-text">File yang dihapus tidak dapat dikembalikan.</p>
                            <div class="modal-actions">
                                <button onclick="closeModal()" class="neo-btn" style="width: auto;">Batal</button>
                                <button onclick="confirmDeleteFile('${attachmentId}')" class="neo-btn btn-primary" style="width: auto; background: var(--acc); color: var(--bg);">Hapus</button>
                            </div>
                        </div>
                    `;
                document.body.appendChild(modal);
                setTimeout(() => modal.classList.add('show'), 10);

                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
                document.addEventListener('keydown', handleEscKey);
            }

            function closeModal() {
                const modal = document.querySelector('.modal-overlay');
                if (modal) {
                    modal.classList.remove('show');
                    setTimeout(() => modal.remove(), 200);
                }
                document.removeEventListener('keydown', handleEscKey);
            }

            function handleEscKey(e) {
                if (e.key === 'Escape') closeModal();
            }

            function confirmTurnIn() {
                closeModal();
                turnInSubmission();
            }

            function confirmUnsubmit() {
                closeModal();
                unsubmitSubmission();
            }

            function confirmDeleteFile(attachmentId) {
                closeModal();
                deleteFile(attachmentId);
            }

            // Delete file function
            function deleteFile(attachmentId) {
                showLoadingBar();

                fetch('{{ route("attachments.destroy", ["classroom" => $classroom, "attachment" => "__ID__"]) }}'.replace('__ID__', attachmentId), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ _method: 'DELETE' })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Hapus juga dari _editSessionAttachmentIds jika ada
                            _editSessionAttachmentIds = _editSessionAttachmentIds.filter(id => id != attachmentId);

                            const fileItem = document.querySelector(`[data-attachment-id="${attachmentId}"]`);
                            if (fileItem) {
                                fileItem.style.transition = 'opacity 0.2s ease';
                                fileItem.style.opacity = '0';
                                setTimeout(() => {
                                    fileItem.remove();

                                    // Check if all files are deleted
                                    const remainingFiles = document.querySelectorAll('#submitted-files [data-attachment-id]');
                                    if (remainingFiles.length === 0 && !_isEditMode) {
                                        // Auto unsubmit if no files left dan tidak sedang mode edit
                                        autoUnsubmitAfterDeleteAll();
                                    }
                                }, 200);
                            }
                            completeLoadingBar();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        errorLoadingBar();
                    });
            }

            // Auto unsubmit when all files deleted
            function autoUnsubmitAfterDeleteAll() {
                fetch('{{ route('classwork.submissions.unsubmit', [$classroom, $classwork, $submission]) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update UI to unsubmitted state
                            const statusBadge = document.querySelector('.cwd-status-badge');
                            statusBadge.className = 'cwd-status-badge status-assigned';
                            statusBadge.innerHTML = '<span class="material-icons-outlined">assignment</span><span>Ditugaskan</span>';

                            const uploadSection = document.getElementById('upload-section');
                            const submittedFiles = document.getElementById('submitted-files');
                            const buttonContainer = document.getElementById('button-container');

                            uploadSection.style.display = 'block';
                            submittedFiles.style.display = 'none';

                            buttonContainer.innerHTML = `
                                <button type="button" onclick="showTurnInModal()" class="neo-btn btn-primary">
                                    <span class="material-icons-outlined">check</span>
                                    Kumpulkan
                                </button>
                            `;
                        }
                    });
            }

            // Turn in submission
            function turnInSubmission() {
                showLoadingBar();

                fetch('{{ route('classwork.submissions.turnin', [$classroom, $classwork, $submission]) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            updateUIAfterTurnIn();
                            completeLoadingBar();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        errorLoadingBar();
                    });
            }

            // Unsubmit submission
            function unsubmitSubmission() {
                showLoadingBar();

                fetch('{{ route('classwork.submissions.unsubmit', [$classroom, $classwork, $submission]) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            updateUIAfterUnsubmit();
                            completeLoadingBar();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        errorLoadingBar();
                    });
            }

            // Update UI after turn in
            function updateUIAfterTurnIn() {
                const statusBadge = document.querySelector('.cwd-status-badge');
                statusBadge.className = 'cwd-status-badge status-turned-in';
                statusBadge.innerHTML = '<span class="material-icons-outlined">check_circle</span><span>Dikumpulkan</span>';

                const uploadSection = document.getElementById('upload-section');
                const submittedFiles = document.getElementById('submitted-files');
                const buttonContainer = document.getElementById('button-container');
                const preview = document.getElementById('upload-preview');

                uploadSection.style.display = 'none';

                // Move preview files to submitted files
                if (preview.innerHTML) {
                    submittedFiles.innerHTML = preview.innerHTML;
                    submittedFiles.querySelectorAll('.file-preview-item').forEach((item, index) => {
                        const link = item.querySelector('a');
                        if (link) {
                            link.setAttribute('target', '_blank');
                            link.onclick = (e) => e.stopPropagation();
                        }

                        // Add delete button (hidden by default)
                        const deleteBtn = document.createElement('button');
                        deleteBtn.type = 'button';
                        deleteBtn.className = 'file-delete-btn';
                        deleteBtn.style.display = 'none';
                        deleteBtn.onclick = (e) => {
                            e.stopPropagation();
                            showDeleteFileModal('temp-' + index);
                        };
                        deleteBtn.innerHTML = '<span class="material-icons-outlined">delete</span>';
                        item.appendChild(deleteBtn);
                    });
                    preview.innerHTML = '';
                }

                submittedFiles.style.display = 'block';

                buttonContainer.innerHTML = `
                        <button type="button" onclick="toggleEditMode()" id="edit-btn" class="neo-btn" style="margin-bottom: 0.5rem;">
                            <span class="material-icons-outlined">edit</span>
                            Edit Pengumpulan
                        </button>
                        <button type="button" onclick="showUnsubmitModal()" id="unsubmit-btn" class="neo-btn btn-secondary">
                            <span class="material-icons-outlined">undo</span>
                            Batalkan Pengumpulan
                        </button>
                    `;
            }

            // Update UI after unsubmit
            function updateUIAfterUnsubmit() {
                _isEditMode = false;
                _editSessionAttachmentIds = [];

                const statusBadge = document.querySelector('.cwd-status-badge');
                statusBadge.className = 'cwd-status-badge status-assigned';
                statusBadge.innerHTML = '<span class="material-icons-outlined">assignment</span><span>Ditugaskan</span>';

                const uploadSection = document.getElementById('upload-section');
                const submittedFiles = document.getElementById('submitted-files');
                const buttonContainer = document.getElementById('button-container');

                uploadSection.style.display = 'block';
                submittedFiles.style.display = 'none';

                buttonContainer.innerHTML = `
                        <button type="button" onclick="showTurnInModal()" class="neo-btn btn-primary">
                            <span class="material-icons-outlined">check</span>
                            Kumpulkan
                        </button>
                    `;
            }

            // Loading bar functions
            function showLoadingBar() {
                const loader = document.createElement('div');
                loader.id = 'submission-loader';
                loader.style.cssText = `
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 0%;
                        height: 3px;
                        background: linear-gradient(90deg, var(--acc), var(--acc2));
                        z-index: 9999;
                        transition: width 0.3s ease;
                    `;
                document.body.appendChild(loader);
                setTimeout(() => loader.style.width = '70%', 10);
            }

            function completeLoadingBar() {
                const loader = document.getElementById('submission-loader');
                if (loader) {
                    loader.style.width = '100%';
                    setTimeout(() => loader.remove(), 300);
                }
            }

            function errorLoadingBar() {
                const loader = document.getElementById('submission-loader');
                if (loader) {
                    loader.style.background = 'var(--red-tx)';
                    loader.style.width = '100%';
                    setTimeout(() => loader.remove(), 300);
                }
            }
        @endif
    </script>

</x-layouts.app>