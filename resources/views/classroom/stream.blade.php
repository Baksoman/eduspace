<x-layouts.app :title="$classroom->name . ' - Stream'" :classroom="$classroom">

{{-- ── Stream page scoped styles (prefix: st-) ── --}}
{{-- Semua token pakai --neo-base/light/dark/deeper dari layout.app --}}
<style>
.st-banner {
    border-radius: 18px;
    overflow: hidden;
    margin-bottom: 1.5rem;
    box-shadow: 6px 6px 16px var(--neo-dark), -4px -4px 10px var(--neo-light);
}

.st-card {
    background: var(--neo-base);
    border-radius: 16px;
    border: 1px solid rgba(184,164,146,0.3);
    box-shadow: 5px 5px 12px var(--neo-dark), -4px -4px 10px var(--neo-light);
    overflow: hidden;
    transition: box-shadow 0.2s ease;
}
.st-card:hover {
    box-shadow: 7px 7px 16px var(--neo-dark), -5px -5px 12px var(--neo-light);
}

/* Post-create form opener row */
.st-post-placeholder {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    padding: 4px 0;
}
.st-post-placeholder p {
    color: #9E8C7A;
    font-size: 14px;
}

/* Inset textarea for compose */
.st-compose-textarea {
    width: 100%;
    background: var(--neo-base);
    border: 1px solid var(--neo-dark);
    border-radius: 12px;
    color: #4A3F35;
    resize: none;
    outline: none;
    font-family: inherit;
    font-size: 14px;
    padding: 12px 16px;
    box-shadow: inset 3px 3px 7px var(--neo-dark), inset -2px -2px 6px var(--neo-light);
    transition: border-color 0.2s ease;
}
.st-compose-textarea:focus { border-color: var(--neo-deeper); }
.st-compose-textarea::placeholder { color: #B8A492; }

/* Dropzone for file upload */
.st-dropzone {
    border-radius: 12px;
    background: var(--neo-base);
    border: 2px dashed transparent;
    transition: all 0.2s ease;
    cursor: pointer;
}

.st-dropzone-empty {
    padding: 32px 16px;
    text-align: center;
    box-shadow: inset 3px 3px 7px var(--neo-dark), inset -2px -2px 6px var(--neo-light);
}

.st-dropzone-empty:hover {
    box-shadow: inset 4px 4px 9px var(--neo-dark), inset -3px -3px 8px var(--neo-light);
}

.st-dropzone-drag {
    border-color: #B87040;
    background: rgba(184, 112, 64, 0.05);
    box-shadow: inset 3px 3px 7px var(--neo-dark), inset -2px -2px 6px var(--neo-light);
}

.st-dropzone-icon {
    font-size: 48px;
    color: #9E8C7A;
    display: block;
    margin-bottom: 8px;
}

.st-dropzone-text {
    font-size: 14px;
    color: #7A6E63;
    font-weight: 500;
}

.st-dropzone-hint {
    font-size: 12px;
    color: #B8A492;
    margin-top: 4px;
}

/* File list in dropzone */
.st-file-list {
    padding: 12px;
    box-shadow: inset 2px 2px 5px var(--neo-dark), inset -2px -2px 5px var(--neo-light);
}

.st-file-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    background: var(--neo-base);
    box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
    margin-bottom: 8px;
    transition: box-shadow 0.15s ease;
}

.st-file-item:last-child {
    margin-bottom: 0;
}

.st-file-icon {
    font-size: 22px;
    color: #9E8C7A;
    flex-shrink: 0;
}

.st-file-info {
    flex: 1;
    min-width: 0;
}

.st-file-name {
    font-size: 13px;
    color: #4A3F35;
    font-weight: 500;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.st-file-size {
    font-size: 11px;
    color: #9E8C7A;
    margin-top: 2px;
}

.st-file-remove {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: none;
    background: var(--neo-base);
    color: #C85A54;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
    transition: all 0.15s ease;
}

.st-file-remove:hover {
    color: #9E3B3B;
    box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
}

.st-file-remove:active {
    box-shadow: inset 2px 2px 4px var(--neo-dark), inset -2px -2px 4px var(--neo-light);
}

.st-dropzone-add-more {
    font-size: 12px;
    color: #B8A492;
    text-align: center;
    padding-top: 8px;
    border-top: 1px solid rgba(184, 164, 146, 0.2);
    margin-top: 8px;
}

/* Cancel plain button */
.st-cancel-btn {
    padding: 7px 14px;
    font-size: 13px;
    color: #9E8C7A;
    background: none;
    border: none;
    cursor: pointer;
    border-radius: 9px;
    transition: color 0.12s ease, box-shadow 0.12s ease;
}
.st-cancel-btn:hover {
    color: #4A3F35;
    box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
}

/* Primary post button — matches neo-hdr-btn style */
.st-primary-btn {
    padding: 7px 18px;
    font-size: 13px;
    font-weight: 600;
    color: var(--neo-light);
    background: #7A6A5A;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 3px 3px 8px var(--neo-dark), -2px -2px 6px var(--neo-light);
    transition: box-shadow 0.15s ease, background 0.15s ease;
}
.st-primary-btn:hover {
    background: #6A5A4A;
    box-shadow: 4px 4px 10px var(--neo-dark), -3px -3px 7px var(--neo-light);
}
.st-primary-btn:active {
    box-shadow: inset 2px 2px 6px #5A4A3A, inset -1px -1px 4px var(--neo-light);
    transform: scale(0.98);
}
.st-primary-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

/* Cancel plain button */
.st-cancel-btn {
    padding: 7px 14px;
    font-size: 13px;
    color: #9E8C7A;
    background: none;
    border: none;
    cursor: pointer;
    border-radius: 9px;
    transition: color 0.12s ease, box-shadow 0.12s ease;
}
.st-cancel-btn:hover {
    color: #4A3F35;
    box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
}
.st-cancel-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Send button */
.st-send-btn {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: none;
    background: var(--neo-base);
    color: #7A6A5A;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
    transition: box-shadow 0.15s ease, color 0.15s ease;
}
.st-send-btn:hover {
    color: #4A3F35;
    box-shadow: 4px 4px 10px var(--neo-dark), -4px -4px 10px var(--neo-light);
}
.st-send-btn:active {
    box-shadow: inset 2px 2px 5px var(--neo-dark), inset -2px -2px 5px var(--neo-light);
}
.st-send-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

/* Comment input row */
.st-comment-input {
    flex: 1;
    background: var(--neo-base);
    border: 1px solid var(--neo-dark);
    color: #4A3F35;
    box-shadow: inset 3px 3px 7px var(--neo-dark), inset -2px -2px 6px var(--neo-light);
    border-radius: 50px;
    outline: none;
    padding: 8px 16px;
    font-size: 13px;
    font-family: inherit;
    transition: border-color 0.2s ease;
}
.st-comment-input:focus { border-color: var(--neo-deeper); }
.st-comment-input::placeholder { color: #B8A492; }
.st-comment-input:disabled { 
    opacity: 0.6;
    cursor: not-allowed;
}

/* Load comments button */
.st-load-comments-btn {
    width: 100%;
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 600;
    color: #7A6A5A;
    background: var(--neo-base);
    border: none;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
    transition: box-shadow 0.15s ease, color 0.15s ease;
}
.st-load-comments-btn:hover {
    color: #4A3F35;
    box-shadow: 4px 4px 10px var(--neo-dark), -4px -4px 10px var(--neo-light);
}
.st-load-comments-btn:active {
    box-shadow: inset 2px 2px 5px var(--neo-dark), inset -2px -2px 5px var(--neo-light);
}
.st-load-comments-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

/* Load more comments button */
.st-load-more-comments-btn {
    width: 100%;
    padding: 7px 14px;
    font-size: 12px;
    font-weight: 600;
    color: #9E8C7A;
    background: var(--neo-base);
    border: none;
    border-radius: 8px;
    cursor: pointer;
    box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
    transition: box-shadow 0.15s ease, color 0.15s ease;
}
.st-load-more-comments-btn:hover {
    color: #4A3F35;
    box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
}
.st-load-more-comments-btn:active {
    box-shadow: inset 2px 2px 4px var(--neo-dark), inset -2px -2px 4px var(--neo-light);
}
.st-load-more-comments-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

/* Mobile nav (override jika perlu) */
.st-mob-nav {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 1.5rem;
    overflow-x: auto;
    padding-bottom: 4px;
}
.st-mob-tab {
    padding: 7px 16px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 500;
    color: #9E8C7A;
    text-decoration: none;
    white-space: nowrap;
    background: var(--neo-base);
    box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
    transition: box-shadow 0.2s ease, color 0.2s ease;
}
.st-mob-tab:hover { color: #4A3F35; }
.st-mob-tab.is-active {
    color: #4A3F35;
    font-weight: 600;
    box-shadow: inset 3px 3px 7px var(--neo-dark), inset -3px -3px 7px var(--neo-light);
}

/* Empty state */
.st-empty {
    text-align: center;
    padding: 48px 0;
    color: #9E8C7A;
}
.st-empty span { color: var(--neo-deeper); font-size: 52px; display: block; margin-bottom: 8px; }
</style>

<div class="max-w-5xl mx-auto p-6">

    {{-- Banner --}}
    <div class="st-banner" style="background: linear-gradient(135deg, {{ $classroom->themeColors()['from'] }}, {{ $classroom->themeColors()['to'] }})">
        <div class="relative p-6 pb-8">
            <div class="absolute inset-0" style="background: rgba(0,0,0,0.08);"></div>
            <div class="relative">
                <h1 class="text-3xl font-bold text-white mb-1" style="text-shadow:0 1px 3px rgba(0,0,0,0.2);">{{ $classroom->name }}</h1>
                <p class="text-sm" style="color:rgba(255,255,255,0.82);">{{ $classroom->section }} · {{ $classroom->subject }}</p>
                @if($classroom->meet_link)
                    <a href="{{ $classroom->meet_link }}" target="_blank"
                       style="margin-top:12px;display:inline-flex;align-items:center;gap:7px;padding:6px 14px;background:rgba(255,255,255,0.22);backdrop-filter:blur(8px);border-radius:9px;font-size:13px;color:#fff;text-decoration:none;border:1px solid rgba(255,255,255,0.3);transition:background 0.15s ease;">
                        <span class="material-icons-outlined" style="font-size:17px;">videocam</span>
                        Google Meet
                    </a>
                @endif
            </div>
        </div>
    </div>



    {{-- Class Code Card (teacher only) --}}
    @if($membership->isTeacherOrCoTeacher())
        <div class="st-code-card">
            <div>
                <div class="st-code-label">Kode Kelas</div>
                <div class="st-code-value">{{ $classroom->class_code }}</div>
            </div>
            @if($classroom->class_code_enabled)
                <span class="st-badge-active">Aktif</span>
            @else
                <span class="st-badge-inactive">Nonaktif</span>
            @endif
        </div>
    @endif

    {{-- Create Post Form --}}
    @can('postToStream', $classroom)
        <div class="st-card p-4 mb-6" x-data="{ 
            expanded: false, 
            submitting: false,
            files: [],
            dragCounter: 0,
            
            get dragOver() {
                return this.dragCounter > 0;
            },
            
            handleDragEnter(e) {
                e.preventDefault();
                e.stopPropagation();
                if (!this.submitting) {
                    this.dragCounter++;
                }
            },
            
            handleDragLeave(e) {
                e.preventDefault();
                e.stopPropagation();
                this.dragCounter--;
                if (this.dragCounter < 0) this.dragCounter = 0;
            },
            
            handleDragOver(e) {
                e.preventDefault();
                e.stopPropagation();
            },
            
            handleDrop(e) {
                e.preventDefault();
                e.stopPropagation();
                this.dragCounter = 0;
                if (!this.submitting && e.dataTransfer.files.length > 0) {
                    this.handleFiles(e.dataTransfer.files);
                    this.$refs.fileInput.files = e.dataTransfer.files;
                }
            },
            
            handleFiles(fileList) {
                this.files = Array.from(fileList).map(file => ({
                    name: file.name,
                    size: file.size,
                    file: file,
                    uploaded: false,
                    error: false
                }));
            },
            
            removeFile(index) {
                this.files.splice(index, 1);
                if(this.files.length === 0) {
                    this.$refs.fileInput.value = '';
                }
            },
            
            formatSize(bytes) {
                if (bytes === 0) return '0 B';
                const k = 1024;
                const sizes = ['B', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return Math.round(bytes / Math.pow(k, i) * 10) / 10 + ' ' + sizes[i];
            }
        }">
            <div x-show="!expanded" @click="expanded = true" class="st-post-placeholder">
                <div class="st-avatar" style="width:38px;height:38px;font-size:13px;">
                    {{ auth()->user()->initials() }}
                </div>
                <p>Buat pengumuman untuk kelas...</p>
            </div>

            <form x-show="expanded" x-transition
                  @submit.prevent="
                      if (submitting) return;
                      submitting = true;
                      window.loadingBar.start();
                      
                      const formData = new FormData($event.target);
                      
                      fetch('{{ route('classroom.posts.store', $classroom) }}', {
                          method: 'POST',
                          body: formData,
                          headers: { 'Accept': 'application/json' }
                      }).then(res => {
                          if (!res.ok) throw new Error('Network response was not ok');
                          return res.json();
                      }).then(data => {
                          if(data.success) {
                              document.getElementById('stream-posts').insertAdjacentHTML('afterbegin', data.html);
                              $event.target.reset();
                              files = [];
                              expanded = false;
                              window.loadingBar.complete();
                              Toastify({ text: 'Pengumuman berhasil diposting!', duration: 3000, gravity: 'top', position: 'right', style: { background: 'linear-gradient(to right, #00b09b, #96c93d)' } }).showToast();
                          }
                      }).catch(error => {
                          console.error('Post error:', error);
                          window.loadingBar.error();
                          Toastify({ text: 'Gagal memposting pengumuman', duration: 3000, gravity: 'top', position: 'right', style: { background: 'linear-gradient(to right, #ff416c, #ff4b2b)' } }).showToast();
                      }).finally(() => {
                          submitting = false;
                      });
                  "
                  enctype="multipart/form-data"
                  class="space-y-3">
                @csrf
                
                {{-- Textarea --}}
                <textarea name="content" rows="3" required
                    class="st-compose-textarea"
                    placeholder="Tulis pengumuman..."
                    :disabled="submitting"></textarea>

                {{-- Dropzone Area --}}
                <div 
                    class="st-dropzone"
                    :class="{
                        'st-dropzone-empty': files.length === 0 && !dragOver,
                        'st-dropzone-drag': dragOver,
                        'st-file-list': files.length > 0 && !dragOver
                    }"
                    @click="if (!submitting) $refs.fileInput.click()"
                    @dragenter="handleDragEnter($event)"
                    @dragleave="handleDragLeave($event)"
                    @dragover="handleDragOver($event)"
                    @drop="handleDrop($event)">
                    
                    {{-- Empty State --}}
                    <div x-show="files.length === 0 && !dragOver" style="pointer-events: none;">
                        <span class="material-icons-outlined st-dropzone-icon">cloud_upload</span>
                        <p class="st-dropzone-text">Klik atau seret file ke sini</p>
                        <p class="st-dropzone-hint">Pilih file untuk dilampirkan</p>
                    </div>

                    {{-- Dragging State --}}
                    <div x-show="dragOver" style="padding: 32px 16px; text-align: center; pointer-events: none;">
                        <span class="material-icons-outlined" style="font-size: 48px; color: #B87040; display: block; margin-bottom: 8px;">cloud_upload</span>
                        <p style="font-size: 14px; color: #7A6E63; font-weight: 500;">Lepaskan file di sini</p>
                    </div>

                    {{-- Files Selected State --}}
                    <div x-show="files.length > 0 && !dragOver" @click.stop style="pointer-events: auto;">
                        <template x-for="(file, index) in files" :key="index">
                            <div class="st-file-item">
                                <span class="material-icons-outlined st-file-icon" 
                                      x-text="file.name.endsWith('.zip') ? 'folder_zip' : (file.name.match(/\.(jpg|jpeg|png|gif|webp|svg)$/i) ? 'image' : 'insert_drive_file')"></span>
                                <div class="st-file-info">
                                    <p class="st-file-name" x-text="file.name"></p>
                                    <p class="st-file-size" x-text="formatSize(file.size)"></p>
                                </div>
                                <button type="button" 
                                        @click.stop="removeFile(index)" 
                                        class="st-file-remove" 
                                        :disabled="submitting">
                                    <span class="material-icons-outlined" style="font-size: 16px;">close</span>
                                </button>
                            </div>
                        </template>
                        <p class="st-dropzone-add-more" @click.stop="$refs.fileInput.click()" style="cursor: pointer;">
                            Klik untuk menambah file lainnya
                        </p>
                    </div>

                    {{-- Hidden File Input --}}
                    <input 
                        type="file" 
                        name="files[]" 
                        multiple 
                        class="hidden" 
                        x-ref="fileInput"
                        :disabled="submitting"
                        @change="handleFiles($event.target.files)"
                        @click.stop>
                </div>

                {{-- Form Actions --}}
                <div class="flex items-center justify-end gap-2">
                    <button type="button" @click="expanded = false; files = []; $event.target.closest('form').reset();" class="st-cancel-btn" :disabled="submitting">Batal</button>
                    <button type="submit" name="action" value="publish" class="st-primary-btn" :disabled="submitting">
                        <span x-show="!submitting">Posting</span>
                        <span x-show="submitting" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memposting...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    @endcan

    {{-- Stream Posts --}}
    <div id="stream-posts" class="space-y-5">
        @forelse($posts as $post)
            <x-stream.post-card :post="$post" :classroom="$classroom" :membership="$membership" />
        @empty
            <div class="st-empty">
                <span class="material-icons-outlined">forum</span>
                <p style="font-size:14px;">Belum ada pengumuman.</p>
            </div>
        @endforelse

        {{ $posts->links() }}
    </div>
</div>

</x-layouts.app>