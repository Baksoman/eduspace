<x-layouts.app :title="$classroom->name . ' - Materi'" :classroom="$classroom">
    @push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
    @endpush

    <div class="min-h-screen neo-bg">
        <div class="max-w-screen-2xl mx-auto p-4 sm:p-6 pt-6">

            {{-- Back Button (only show when coming from "Semua Materi") --}}
            @if(isset($showBackButton) && $showBackButton)
                <div class="mb-6">
                    <a href="{{ route('materials.all') }}" class="inline-flex items-center gap-2 text-sm font-medium hover:underline" style="color: var(--text-main);">
                        <span class="material-icons-outlined text-lg">arrow_back</span>
                        Kembali ke Semua Materi
                    </a>
                </div>
            @endif

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold flex items-center gap-3" style="color: var(--text-main)">
                        <div class="mt-icon-wrap">
                            <span class="material-icons-outlined text-white text-2xl">folder_special</span>
                        </div>
                        Materi
                    </h1>
                </div>

                @if($classroom->isTeacherOrCoTeacher(auth()->user()))
                    <button onclick="materiApp.openUploadModal()" class="mt-upload-btn w-full sm:w-auto justify-center">
                        <span class="material-icons-outlined text-xl">cloud_upload</span>
                        <span>Upload Materi</span>
                    </button>
                @endif
            </div>

            {{-- Search Bar & View Mode Switcher --}}
            <div class="mb-6 space-y-4">
                <div class="flex flex-col sm:flex-row gap-4">
                    {{-- Search --}}
                    <div class="flex-1">
                        <div class="mt-search-box">
                            <span class="material-icons-outlined">search</span>
                            <input 
                                type="text" 
                                id="searchInput" 
                                placeholder="Cari nama file atau nama pengupload..."
                                class="mt-search-input"
                            >
                        </div>
                    </div>

                    {{-- View Mode --}}
                    <div class="flex gap-2">
                        <button onclick="materiApp.setViewMode('all')" id="btnModeAll" class="mt-mode-btn active">
                            <span class="material-icons-outlined">grid_view</span>
                            <span class="hidden sm:inline">Semua</span>
                        </button>
                        <button onclick="materiApp.setViewMode('topic')" id="btnModeTopic" class="mt-mode-btn">
                            <span class="material-icons-outlined">topic</span>
                            <span class="hidden sm:inline">Per Topik</span>
                        </button>
                        <button onclick="materiApp.setViewMode('week')" id="btnModeWeek" class="mt-mode-btn">
                            <span class="material-icons-outlined">calendar_view_week</span>
                            <span class="hidden sm:inline">Per Minggu</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Loading State --}}
            <div id="loadingState" class="mt-loading">
                <span class="material-icons-outlined mt-spin">refresh</span>
                <p>Memuat materi...</p>
            </div>

            {{-- Empty State --}}
            <div id="emptyState" class="mt-empty" style="display: none;">
                <span class="material-icons-outlined">folder_off</span>
                <p>Belum ada materi yang tersedia</p>
            </div>

            {{-- Main Content Container --}}
            <div id="contentContainer"></div>

        </div>
    </div>

    {{-- Upload Modal --}}
    <div id="uploadModal" class="mt-modal-overlay" style="display: none;">
        <div class="mt-modal-backdrop" onclick="materiApp.closeUploadModal()"></div>
        <div class="mt-modal">
            <h3 class="text-xl font-bold mb-6 flex items-center gap-3" style="color: #4A3F35;">
                <span class="material-icons-outlined text-2xl" style="color: var(--neo-deeper);">cloud_upload</span>
                Upload Materi Baru
            </h3>

            <form id="uploadForm">
                {{-- File Picker --}}
                <label class="block mb-6">
                    <div id="dropzone" class="mt-dropzone">
                        <div class="flex flex-col items-center justify-center py-8">
                            <span class="material-icons-outlined mt-dropzone-icon">cloud_upload</span>
                            <p class="mt-dropzone-label">Pilih File untuk Diunggah</p>
                            <p style="font-size:12px;color:#B8A492;margin-top:4px;">Maksimal 50MB</p>
                        </div>
                    </div>
                    <input type="file" id="fileInput" class="hidden" accept="*/*">
                </label>

                {{-- Smart Categorization --}}
                <div id="smartCat" style="display: none;" class="mt-smart-box mb-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-icons-outlined" style="font-size:18px;color:#B87040;">auto_awesome</span>
                        <p style="font-size:11px;font-weight:700;color:#7A5A30;letter-spacing:0.07em;text-transform:uppercase;">
                            Smart Categorization
                        </p>
                    </div>
                    <p style="font-size:13px;color:#7A6E63;margin-bottom:10px;">Sistem akan mengorganisir file ini ke dalam folder:</p>
                    <select id="topicSelect" class="mt-select">
                        <option value="">📌 Umum (Belum Terkategori)</option>
                        @foreach($topics as $topic)
                            <option value="{{ $topic->id }}">📚 {{ $topic->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="materiApp.closeUploadModal()" class="mt-btn-cancel">
                        Batal
                    </button>
                    <button type="submit" id="uploadBtn" disabled class="mt-btn-primary">
                        <span id="uploadBtnText">Upload Sekarang</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Preview Modal --}}
    <div id="previewModal" class="mt-modal-overlay" style="display: none;">
        <div class="mt-modal-backdrop" onclick="materiApp.closePreview()"></div>
        
        <div class="mt-preview-container">
            {{-- Preview Header --}}
            <div class="mt-preview-header">
                <div class="flex items-center gap-3 min-w-0">
                    <span id="previewIcon" class="material-icons-outlined text-2xl flex-shrink-0" style="color: var(--neo-deeper);"></span>
                    <div class="min-w-0">
                        <h3 id="previewTitle" class="font-bold text-base truncate" style="color: #4A3F35;"></h3>
                        <p id="previewMime" style="font-size:11px;color:#9E8C7A;"></p>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <a id="previewDownload" href="#" download class="mt-btn-cancel flex items-center gap-2">
                        <span class="material-icons-outlined" style="font-size:18px;">download</span>
                        <span class="hidden sm:inline">Download</span>
                    </a>
                    <button onclick="materiApp.closePreview()" class="mt-close-btn">
                        <span class="material-icons-outlined" style="font-size:22px;">close</span>
                    </button>
                </div>
            </div>

            {{-- Preview Content --}}
            <div class="mt-preview-body">
                <div id="previewContent" class="w-full h-full overflow-auto p-4 sm:p-6"></div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }

        /* ═══════ LOADING & EMPTY STATES ═══════ */
        .mt-loading {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-center;
            padding: 60px 20px;
            color: var(--text-muted);
        }
        .mt-loading .material-icons-outlined {
            font-size: 48px;
            color: var(--neo-deeper);
            margin-bottom: 16px;
        }

        .mt-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-center;
            padding: 80px 20px;
            color: var(--text-muted);
        }
        .mt-empty .material-icons-outlined {
            font-size: 60px;
            color: var(--neo-deeper);
            margin-bottom: 16px;
        }

        /* ═══════ SEARCH BOX ═══════ */
        .mt-search-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            background: var(--bg);
            border-radius: 16px;
            box-shadow: inset 3px 3px 8px var(--shadow-dark), inset -3px -3px 8px var(--shadow-light);
            transition: box-shadow 0.2s ease;
        }
        .mt-search-box:focus-within {
            box-shadow: inset 4px 4px 10px var(--shadow-dark), inset -4px -4px 10px var(--shadow-light);
        }
        .mt-search-box .material-icons-outlined {
            color: var(--text-muted);
            flex-shrink: 0;
        }
        .mt-search-input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            font-size: 14px;
            color: var(--text-main);
        }
        .mt-search-input::placeholder {
            color: var(--text-sub);
        }

        /* ═══════ MODE BUTTONS ═══════ */
        .mt-mode-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border-radius: 14px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
            background: var(--bg);
            cursor: pointer;
            box-shadow: 3px 3px 8px var(--shadow-dark), -3px -3px 8px var(--shadow-light);
            transition: all 0.2s ease;
        }
        .mt-mode-btn:hover:not(:disabled) {
            color: var(--text-main);
            box-shadow: 5px 5px 12px var(--shadow-dark), -5px -5px 12px var(--shadow-light);
        }
        .mt-mode-btn.active {
            color: white;
            background: linear-gradient(135deg, var(--accent), var(--dark));
            box-shadow: inset 3px 3px 8px rgba(0,0,0,0.15), inset -2px -2px 6px rgba(255,255,255,0.1);
        }
        .mt-mode-btn:disabled {
            cursor: not-allowed;
            opacity: 0.6;
            pointer-events: none;
        }
        .mt-mode-btn:disabled.active {
            opacity: 0.8;
        }

        /* ═══════ HEADER ELEMENTS ═══════ */
        .mt-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--accent), var(--dark));
            box-shadow: 4px 4px 10px var(--shadow-dark), -3px -3px 8px var(--shadow-light);
            flex-shrink: 0;
        }

        .mt-upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            border-radius: 14px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            color: white;
            background: linear-gradient(135deg, var(--accent), var(--dark));
            cursor: pointer;
            box-shadow: 4px 4px 12px var(--shadow-dark), -3px -3px 8px var(--shadow-light);
            transition: box-shadow 0.25s ease;
        }
        .mt-upload-btn:hover {
            box-shadow: 6px 6px 16px var(--shadow-dark), -4px -4px 10px var(--shadow-light);
        }
        .mt-upload-btn:active {
            box-shadow: inset 3px 3px 8px rgba(0,0,0,0.2), inset -2px -2px 6px rgba(255,255,255,0.1);
        }

        /* ═══════ FOLDER CARD ═══════ */
        .mt-folder-card {
            display: block;
            padding: 24px;
            border-radius: 24px;
            background: var(--bg);
            cursor: pointer;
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
        .mt-folder-card:hover {
            transform: translateY(-4px);
            box-shadow: 12px 12px 28px var(--shadow-dark), -12px -12px 28px var(--shadow-light);
        }

        .mt-folder-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #FDB777, #F8A554);
            box-shadow: 3px 3px 8px rgba(0,0,0,0.1);
        }
        .mt-folder-badge {
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 600;
            background: var(--bg);
            color: var(--text-main);
            box-shadow: inset 2px 2px 4px var(--shadow-dark), inset -2px -2px 4px var(--shadow-light);
        }
        .mt-folder-name {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .mt-folder-sub {
            font-size: 12px;
            color: var(--text-sub);
        }

        /* ═══════ FILE CARD ═══════ */
        .mt-file-card {
            display: block;
            padding: 20px;
            border-radius: 20px;
            background: var(--bg);
            box-shadow: 6px 6px 16px var(--shadow-dark), -6px -6px 16px var(--shadow-light);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s forwards;
        }
        .mt-file-card:hover {
            transform: translateY(-2px);
            box-shadow: 8px 8px 20px var(--shadow-dark), -8px -8px 20px var(--shadow-light);
        }
        .mt-file-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .mt-file-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 8px;
        }
        .mt-file-meta {
            font-size: 12px;
            color: var(--text-sub);
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 4px;
        }
        .mt-file-uploader {
            font-size: 12px;
            color: var(--text-muted);
        }
        .mt-dl-btn {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg);
            color: var(--accent);
            border: none;
            cursor: pointer;
            box-shadow: 3px 3px 8px var(--shadow-dark), -3px -3px 8px var(--shadow-light);
            transition: all 0.2s ease;
            flex-shrink: 0;
            text-decoration: none;
        }
        .mt-dl-btn:hover {
            box-shadow: 5px 5px 12px var(--shadow-dark), -5px -5px 12px var(--shadow-light);
            transform: translateY(-1px);
        }
        .mt-dl-btn:active {
            box-shadow: inset 2px 2px 4px var(--shadow-dark), inset -2px -2px 4px var(--shadow-light);
            transform: translateY(0);
        }

        /* ═══════ MODALS ═══════ */
        .mt-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 110;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .mt-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(8px);
        }
        .mt-modal {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 600px;
            padding: 32px;
            border-radius: 32px;
            background: var(--bg);
            box-shadow: 12px 12px 30px rgba(0,0,0,0.3), -12px -12px 30px rgba(255,255,255,0.1);
        }

        /* ═══════ DROPZONE ═══════ */
        .mt-dropzone {
            border: 3px dashed var(--shadow-dark);
            border-radius: 20px;
            padding: 12px;
            background: var(--bg);
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .mt-dropzone:hover {
            border-color: var(--accent);
        }
        .mt-dropzone.is-selected {
            border-color: var(--accent);
            background: linear-gradient(135deg, rgba(203,185,164,0.1), rgba(164,141,114,0.1));
        }
        .mt-dropzone-icon {
            font-size: 48px;
            color: var(--text-muted);
            transition: all 0.2s ease;
        }
        .mt-dropzone-icon.is-selected {
            color: var(--accent);
        }
        .mt-dropzone-label {
            margin-top: 12px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
        }

        .mt-smart-box {
            padding: 16px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(203,185,164,0.15), rgba(164,141,114,0.1));
            border: 2px solid rgba(203,185,164,0.3);
        }

        .mt-select {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: none;
            background: var(--bg);
            color: var(--text-main);
            font-size: 14px;
            box-shadow: inset 2px 2px 6px var(--shadow-dark), inset -2px -2px 6px var(--shadow-light);
            outline: none;
        }

        /* ═══════ BUTTONS ═══════ */
        .mt-btn-cancel {
            padding: 10px 20px;
            border-radius: 12px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            background: var(--bg);
            cursor: pointer;
            box-shadow: 3px 3px 8px var(--shadow-dark), -3px -3px 8px var(--shadow-light);
            transition: box-shadow 0.2s ease;
        }
        .mt-btn-cancel:hover {
            box-shadow: 5px 5px 12px var(--shadow-dark), -5px -5px 12px var(--shadow-light);
        }

        .mt-btn-primary {
            padding: 10px 24px;
            border-radius: 12px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            color: white;
            background: linear-gradient(135deg, var(--accent), var(--dark));
            cursor: pointer;
            box-shadow: 4px 4px 12px var(--shadow-dark), -3px -3px 8px var(--shadow-light);
            transition: all 0.2s ease;
        }
        .mt-btn-primary:hover:not(:disabled) {
            box-shadow: 6px 6px 16px var(--shadow-dark), -4px -4px 10px var(--shadow-light);
        }
        .mt-btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .mt-close-btn {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: none;
            background: var(--bg);
            color: var(--text-main);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 3px 3px 8px var(--shadow-dark), -3px -3px 8px var(--shadow-light);
        }

        /* ═══════ PREVIEW ═══════ */
        .mt-preview-container {
            position: relative;
            z-index: 10;
            width: 100%;
            height: 100%;
            max-width: 1200px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
        }
        .mt-preview-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 20px 24px;
            background: var(--bg);
            border-radius: 24px;
            box-shadow: 8px 8px 20px rgba(0,0,0,0.2);
            margin-bottom: 16px;
        }
        .mt-preview-body {
            flex: 1;
            background: var(--bg);
            border-radius: 24px;
            box-shadow: 8px 8px 20px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        /* ═══════ ANIMATIONS ═══════ */
        .mt-spin {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ═══════ RESPONSIVE ═══════ */
        @media (max-width: 640px) {
            .mt-modal {
                padding: 24px;
                border-radius: 24px;
            }
            .mt-preview-header {
                padding: 16px;
                border-radius: 16px;
            }
            .mt-preview-body {
                border-radius: 16px;
            }
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.6.0/mammoth.browser.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        // Use window scope to prevent redeclaration error on SPA navigation
        window.materiApp = {
            currentMode: 'all',
            currentFolder: null,
            materials: [],
            folders: [],
            searchTimeout: null,
            uploadingFile: null,
            isLoading: false, // Flag untuk block multiple requests

            init() {
                this.setupEventListeners();
                this.loadContent();
            },

            setupEventListeners() {
                // Search with debounce
                const searchInput = document.getElementById('searchInput');
                if (searchInput) {
                    searchInput.addEventListener('input', (e) => {
                        clearTimeout(this.searchTimeout);
                        this.searchTimeout = setTimeout(() => {
                            this.loadContent();
                        }, 500);
                    });
                }

                // File upload (only if upload form exists)
                const fileInput = document.getElementById('fileInput');
                const dropzone = document.getElementById('dropzone');
                const uploadForm = document.getElementById('uploadForm');
                
                if (fileInput && dropzone && uploadForm) {
                    dropzone.addEventListener('click', () => fileInput.click());
                    
                    fileInput.addEventListener('change', (e) => {
                        if (e.target.files[0]) {
                            this.handleFileSelect(e.target.files[0]);
                        }
                    });

                    // Form submit
                    uploadForm.addEventListener('submit', (e) => {
                        e.preventDefault();
                        this.submitUpload();
                    });
                }
            },

            setViewMode(mode) {
                // Block jika masih loading
                if (this.isLoading) {
                    console.log('Masih loading, tunggu sebentar...');
                    return;
                }
                
                this.currentMode = mode;
                this.currentFolder = null;
                
                // Update button states
                document.getElementById('btnModeAll').classList.toggle('active', mode === 'all');
                document.getElementById('btnModeTopic').classList.toggle('active', mode === 'topic');
                document.getElementById('btnModeWeek').classList.toggle('active', mode === 'week');
                
                this.loadContent();
            },

            async loadContent() {
                // Jika sedang loading, batalkan request
                if (this.isLoading) {
                    console.log('Request dibatalkan, masih loading...');
                    return;
                }
                
                const contentContainer = document.getElementById('contentContainer');
                const loadingState = document.getElementById('loadingState');
                const emptyState = document.getElementById('emptyState');
                
                // Set loading state
                this.isLoading = true;
                this.disableViewModeButtons();
                
                loadingState.style.display = 'flex';
                emptyState.style.display = 'none';
                contentContainer.innerHTML = '';

                try {
                    if (this.currentMode === 'all') {
                        await this.loadAllFiles();
                    } else {
                        await this.loadFolderView();
                    }
                } catch (error) {
                    console.error('Error loading content:', error);
                    emptyState.querySelector('p').textContent = 'Terjadi kesalahan saat memuat data';
                    emptyState.style.display = 'flex';
                } finally {
                    loadingState.style.display = 'none';
                    // Reset loading state
                    this.isLoading = false;
                    this.enableViewModeButtons();
                }
            },

            disableViewModeButtons() {
                const buttons = ['btnModeAll', 'btnModeTopic', 'btnModeWeek'];
                buttons.forEach(btnId => {
                    const btn = document.getElementById(btnId);
                    btn.disabled = true;
                    
                    // Jika button active, tambahkan spinner
                    if (btn.classList.contains('active')) {
                        const icon = btn.querySelector('.material-icons-outlined');
                        if (icon) {
                            icon.dataset.originalIcon = icon.textContent;
                            icon.textContent = 'refresh';
                            icon.classList.add('mt-spin');
                        }
                    }
                });
            },

            enableViewModeButtons() {
                const buttons = ['btnModeAll', 'btnModeTopic', 'btnModeWeek'];
                buttons.forEach(btnId => {
                    const btn = document.getElementById(btnId);
                    btn.disabled = false;
                    
                    // Kembalikan icon original
                    const icon = btn.querySelector('.material-icons-outlined');
                    if (icon && icon.dataset.originalIcon) {
                        icon.textContent = icon.dataset.originalIcon;
                        icon.classList.remove('mt-spin');
                        delete icon.dataset.originalIcon;
                    }
                });
            },

            async loadAllFiles() {
                const searchQuery = document.getElementById('searchInput').value;
                const url = new URL('{{ route('classroom.materi.data', $classroom) }}');
                if (searchQuery) url.searchParams.set('search', searchQuery);
                url.searchParams.set('mode', 'all');

                try {
                    const response = await fetch(url);
                    if (!response.ok) throw new Error('Failed to fetch materials');
                    
                    const data = await response.json();
                    this.materials = data.materials || [];

                    if (this.materials.length === 0) {
                        document.getElementById('emptyState').style.display = 'flex';
                        return;
                    }

                    this.renderAllFiles();
                } catch (error) {
                    console.error('Error loading materials:', error);
                    throw error;
                }
            },

            renderAllFiles() {
                const container = document.getElementById('contentContainer');
                const grid = document.createElement('div');
                grid.className = 'grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6';
                
                this.materials.forEach((material, index) => {
                    const card = this.createFileCard(material);
                    card.style.animationDelay = `${index * 0.05}s`;
                    grid.appendChild(card);
                });
                
                container.appendChild(grid);
            },

            async loadFolderView() {
                const searchQuery = document.getElementById('searchInput').value;
                
                if (this.currentFolder) {
                    // Show files in folder
                    this.renderFolderFiles();
                } else {
                    // Show folders
                    const url = new URL('{{ route('classroom.materi.folders', $classroom) }}');
                    url.searchParams.set('mode', this.currentMode);
                    if (searchQuery) url.searchParams.set('search', searchQuery);

                    try {
                        const response = await fetch(url);
                        if (!response.ok) throw new Error('Failed to fetch folders');
                        
                        const data = await response.json();
                        this.folders = data.folders || [];

                        if (this.folders.length === 0) {
                            document.getElementById('emptyState').style.display = 'flex';
                            return;
                        }

                        this.renderFolders();
                    } catch (error) {
                        console.error('Error loading folders:', error);
                        throw error;
                    }
                }
            },

            renderFolders() {
                const container = document.getElementById('contentContainer');
                const grid = document.createElement('div');
                grid.className = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6';
                
                this.folders.forEach((folder, index) => {
                    const card = this.createFolderCard(folder);
                    card.style.animationDelay = `${index * 0.05}s`;
                    grid.appendChild(card);
                });
                
                container.appendChild(grid);
            },

            renderFolderFiles() {
                const container = document.getElementById('contentContainer');
                
                // Back button
                const backBtn = document.createElement('button');
                backBtn.className = 'mb-6 inline-flex items-center gap-2 text-sm font-medium text-[var(--text-main)] hover:text-[var(--accent)]';
                backBtn.innerHTML = '<span class="material-icons-outlined">arrow_back</span> Kembali';
                backBtn.onclick = () => {
                    this.currentFolder = null;
                    this.loadContent();
                };
                container.appendChild(backBtn);
                
                // Files grid
                const grid = document.createElement('div');
                grid.className = 'grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6';
                
                this.currentFolder.materials.forEach((material, index) => {
                    const card = this.createFileCard(material);
                    card.style.animationDelay = `${index * 0.05}s`;
                    grid.appendChild(card);
                });
                
                container.appendChild(grid);
            },

            createFolderCard(folder) {
                const card = document.createElement('button');
                card.className = 'mt-folder-card';
                card.onclick = () => {
                    this.currentFolder = folder;
                    this.loadContent();
                };
                
                const iconColor = folder.type === 'week' ? '#9B59B6' : '#FDB777';
                const icon = folder.type === 'week' ? 'calendar_month' : 'topic';
                
                card.innerHTML = `
                    <div class="flex items-center justify-between mb-5">
                        <div class="mt-folder-icon" style="background: linear-gradient(135deg, ${iconColor}, ${iconColor}dd);">
                            <span class="material-icons-outlined text-3xl text-white">${icon}</span>
                        </div>
                        <span class="mt-folder-badge">${folder.count} File</span>
                    </div>
                    <h3 class="mt-folder-name">${this.escapeHtml(folder.name)}</h3>
                    <p class="mt-folder-sub">${folder.topic_name || (folder.type === 'week' ? 'Materi per Minggu' : 'Topik Pembelajaran')}</p>
                `;
                
                return card;
            },

            createFileCard(material) {
                const card = document.createElement('div');
                card.className = 'mt-file-card';
                
                const iconClass = this.getIconClass(material.icon);
                
                card.innerHTML = `
                    <div class="flex items-start gap-4">
                        <div class="mt-file-icon ${iconClass}">
                            <span class="material-icons-outlined text-2xl">${material.icon}</span>
                        </div>
                        <div class="flex-1 min-w-0 text-left">
                            <h4 class="mt-file-name truncate">${this.escapeHtml(material.title)}</h4>
                            <div class="mt-file-meta">
                                <span>${material.file_size_human}</span>
                                <span>·</span>
                                <span>${material.formatted_date}</span>
                            </div>
                            <p class="mt-file-uploader">Oleh ${this.escapeHtml(material.uploader.name)}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button onclick="materiApp.previewFile(${JSON.stringify(material).replace(/"/g, '&quot;')})" class="mt-dl-btn" title="Lihat File">
                                <span class="material-icons-outlined">visibility</span>
                            </button>
                            <a href="${material.download_url}" download class="mt-dl-btn" title="Download File">
                                <span class="material-icons-outlined">download</span>
                            </a>
                        </div>
                    </div>
                `;
                
                return card;
            },

            getIconClass(icon) {
                const classes = {
                    'image': 'bg-purple-100 text-purple-600',
                    'picture_as_pdf': 'bg-red-100 text-red-600',
                    'description': 'bg-blue-100 text-blue-600',
                    'table_chart': 'bg-green-100 text-green-600',
                    'slideshow': 'bg-orange-100 text-orange-600',
                    'folder_zip': 'bg-amber-100 text-amber-600',
                    'video_file': 'bg-pink-100 text-pink-600',
                    'audio_file': 'bg-teal-100 text-teal-600',
                    'code': 'bg-gray-100 text-gray-600'
                };
                return classes[icon] || 'bg-gray-100 text-gray-500';
            },

            openUploadModal() {
                document.getElementById('uploadModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            },

            closeUploadModal() {
                document.getElementById('uploadModal').style.display = 'none';
                document.body.style.overflow = '';
                document.getElementById('fileInput').value = '';
                document.getElementById('dropzone').classList.remove('is-selected');
                document.querySelector('.mt-dropzone-icon').classList.remove('is-selected');
                document.querySelector('.mt-dropzone-label').textContent = 'Pilih File untuk Diunggah';
                document.getElementById('smartCat').style.display = 'none';
                document.getElementById('uploadBtn').disabled = true;
                this.uploadingFile = null;
            },

            handleFileSelect(file) {
                if (file.size > 52428800) { // 50MB
                    alert('Ukuran file maksimal 50MB');
                    return;
                }

                this.uploadingFile = file;
                
                // Update UI
                document.getElementById('dropzone').classList.add('is-selected');
                document.querySelector('.mt-dropzone-icon').classList.add('is-selected');
                document.querySelector('.mt-dropzone-icon').textContent = 'check_circle';
                document.querySelector('.mt-dropzone-label').textContent = file.name;
                document.getElementById('smartCat').style.display = 'block';
                document.getElementById('uploadBtn').disabled = false;

                // Smart categorization
                this.guessTopicFromFilename(file.name);
            },

            guessTopicFromFilename(filename) {
                const select = document.getElementById('topicSelect');
                const lowerFilename = filename.toLowerCase();
                
                for (let option of select.options) {
                    if (option.value === '') continue;
                    
                    const topicName = option.text.replace('📚 ', '').toLowerCase();
                    if (lowerFilename.includes(topicName)) {
                        select.value = option.value;
                        return;
                    }
                }
            },

            async submitUpload() {
                if (!this.uploadingFile) return;

                const uploadBtn = document.getElementById('uploadBtn');
                const uploadBtnText = document.getElementById('uploadBtnText');
                
                uploadBtn.disabled = true;
                uploadBtnText.innerHTML = '<span class="material-icons-outlined mt-spin inline-block mr-2">sync</span>Mengunggah...';

                const formData = new FormData();
                formData.append('file', this.uploadingFile);
                
                const topicId = document.getElementById('topicSelect').value;
                if (topicId) formData.append('topic_id', topicId);

                try {
                    const response = await fetch('{{ route('classroom.materi.upload', $classroom) }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    const data = await response.json();
                    
                    if (data.success) {
                        this.closeUploadModal();
                        this.loadContent();
                        this.showNotification('Materi berhasil diunggah!', 'success');
                    } else {
                        throw new Error(data.message || 'Upload gagal');
                    }
                } catch (error) {
                    console.error('Upload error:', error);
                    this.showNotification('Terjadi kesalahan saat upload: ' + error.message, 'error');
                } finally {
                    uploadBtn.disabled = false;
                    uploadBtnText.textContent = 'Upload Sekarang';
                }
            },

            async previewFile(material) {
                // For images, PDFs, and Office docs - open in new tab
                if (material.mime_type?.startsWith('image/') || 
                    material.mime_type === 'application/pdf' ||
                    material.mime_type?.includes('word') ||
                    material.mime_type?.includes('sheet') ||
                    material.mime_type?.includes('presentation') ||
                    material.file_name?.match(/\.(docx?|xlsx?|pptx?)$/i)) {
                    
                    // Create preview URL that opens in new tab
                    const previewUrl = `/materials/${material.id}/view`;
                    window.open(previewUrl, '_blank');
                    return;
                }
                
                // For ZIP files - show modal popup
                if (material.mime_type === 'application/zip' || material.file_name?.endsWith('.zip')) {
                    this.showZipPreview(material);
                    return;
                }
                
                // For other files - show download option
                if (confirm(`Pratinjau tidak tersedia untuk tipe file ini. Download file sekarang?`)) {
                    window.location.href = material.download_url;
                }
            },

            async showZipPreview(material) {
                document.getElementById('previewModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
                
                document.getElementById('previewIcon').textContent = 'folder_zip';
                document.getElementById('previewTitle').textContent = material.title;
                document.getElementById('previewMime').textContent = material.mime_type;
                document.getElementById('previewDownload').href = material.download_url;
                
                const contentDiv = document.getElementById('previewContent');
                contentDiv.innerHTML = '<div class="flex items-center justify-center h-full"><span class="material-icons-outlined text-6xl mt-spin text-[var(--neo-deeper)]">refresh</span></div>';

                try {
                    const response = await fetch(material.url);
                    const arrayBuffer = await response.arrayBuffer();
                    const zip = await JSZip.loadAsync(arrayBuffer);
                    
                    let fileList = '<div class="space-y-2">';
                    let fileCount = 0;
                    let totalSize = 0;
                    
                    zip.forEach((relativePath, file) => {
                        const icon = file.dir ? 'folder' : 'description';
                        const color = file.dir ? 'text-amber-600' : 'text-gray-600';
                        const size = file.dir ? '' : ` <span class="text-xs text-gray-400">(${this.formatBytes(file._data?.uncompressedSize || 0)})</span>`;
                        fileList += `
                            <div class="flex items-center gap-2 py-2 px-3 rounded-lg hover:bg-gray-50">
                                <span class="material-icons-outlined text-lg ${color}">${icon}</span>
                                <span class="flex-1 text-sm">${this.escapeHtml(relativePath)}</span>
                                ${size}
                            </div>
                        `;
                        if (!file.dir) fileCount++;
                    });
                    fileList += '</div>';
                    
                    contentDiv.innerHTML = `
                        <div class="max-w-3xl mx-auto">
                            <div class="mb-6 p-4 bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl border border-amber-200">
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="material-icons-outlined text-2xl text-amber-600">folder_zip</span>
                                    <div>
                                        <h3 class="font-bold text-lg" style="color: #4A3F35;">Isi File ZIP</h3>
                                        <p class="text-sm text-gray-600">${fileCount} file ditemukan</p>
                                    </div>
                                </div>
                            </div>
                            ${fileList}
                        </div>
                    `;
                } catch (error) {
                    console.error('ZIP preview error:', error);
                    contentDiv.innerHTML = `
                        <div class="text-center py-12">
                            <span class="material-icons-outlined text-6xl text-red-400">error</span>
                            <p class="text-red-600 mt-4">Gagal memuat isi file ZIP</p>
                        </div>
                    `;
                }
            },

            formatBytes(bytes) {
                if (bytes === 0) return '0 B';
                const k = 1024;
                const sizes = ['B', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return Math.round(bytes / Math.pow(k, i) * 10) / 10 + ' ' + sizes[i];
            },

            closePreview() {
                document.getElementById('previewModal').style.display = 'none';
                document.body.style.overflow = '';
            },

            getLanguageFromMime(mime) {
                if (mime.includes('javascript')) return 'javascript';
                if (mime.includes('json')) return 'json';
                if (mime.includes('html')) return 'html';
                if (mime.includes('css')) return 'css';
                if (mime.includes('python')) return 'python';
                return 'plaintext';
            },

            escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            },

            showNotification(message, type = 'info') {
                // Simple notification - you can enhance this with a toast library
                alert(message);
            }
        };

        // Initialize on DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => materiApp.init());
        } else {
            materiApp.init();
        }
    </script>
</x-layouts.app>
