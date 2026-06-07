@props(['post', 'classroom', 'membership'])

<div class="st-card">

    {{-- Post Header --}}
    <div class="p-4 pb-2 flex items-start justify-between">
        <div class="flex items-center gap-3">
            <div class="st-avatar" style="width:38px;height:38px;font-size:13px;">
                {{ $post->author->initials() }}
            </div>
            <div>
                <p style="font-weight:700;font-size:14px;color:#4A3F35;">{{ $post->author->name }}</p>
                <p style="font-size:12px;color:#9E8C7A;">{{ $post->published_at?->diffForHumans() }}</p>
            </div>
        </div>

        <div class="flex items-center gap-1">
            @if($post->is_pinned)
                <span class="material-icons-outlined" style="font-size:18px;color:#B87040;" title="Disematkan">push_pin</span>
            @endif

            @if($membership->isTeacherOrCoTeacher() || $post->author_id === auth()->id())
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="st-more-btn">
                        <span class="material-icons-outlined" style="font-size:18px;">more_vert</span>
                    </button>
                    <div x-show="open" @click.outside="open = false"
                         class="st-dropdown absolute right-0 mt-1 z-10" style="width:160px;"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100">
                        
                        @if($membership->isTeacherOrCoTeacher())
                            <form @submit.prevent="
                                window.loadingBar.start();
                                fetch($event.target.action, {
                                    method: 'POST',
                                    body: new FormData($event.target)
                                }).then(res => {
                                    if(res.ok) {
                                        window.location.reload();
                                        window.loadingBar.complete();
                                    } else {
                                        throw new Error('Failed');
                                    }
                                }).catch(() => {
                                    window.loadingBar.error();
                                    Toastify({ text: 'Gagal mengubah status pin', duration: 3000, gravity: 'top', position: 'right', style: { background: 'linear-gradient(to right, #ff416c, #ff4b2b)' } }).showToast();
                                });
                            " method="POST" action="{{ route('classroom.posts.pin', [$classroom, $post]) }}">
                                @csrf
                                <button type="submit" class="st-dropdown-item">
                                    <span class="material-icons-outlined" style="font-size:15px;">push_pin</span>
                                    {{ $post->is_pinned ? 'Lepas Pin' : 'Sematkan' }}
                                </button>
                            </form>
                        @endif
                        
                        @if($membership->isTeacherOrCoTeacher() || $post->author_id === auth()->id())
                            <button type="button" @click="
                                open = false;
                                window.showDeleteConfirm('{{ $post->id }}', '{{ route('classroom.posts.destroy', [$classroom, $post]) }}');
                            " class="st-dropdown-item danger">
                                <span class="material-icons-outlined" style="font-size:15px;">delete</span>
                                Hapus
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Post Content --}}
    <div class="px-4 pb-3">
        <p style="font-size:14px;color:#4A3F35;white-space:pre-line;line-height:1.65;">{{ $post->content }}</p>
    </div>

    {{-- Attachments --}}
    @if($post->attachments->count() > 0)
        <div class="px-4 pb-3 space-y-2">
            @foreach($post->attachments as $att)
                @php
                    $extension = $att->storage_path ? strtolower(pathinfo($att->storage_path, PATHINFO_EXTENSION)) : null;
                    $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
                    $isZip = $extension === 'zip';
                @endphp

                @if($isImage)
                    {{-- Image Preview with buttons --}}
                    <div class="st-image-preview">
                        <img src="{{ $att->url }}" alt="{{ $att->title }}" 
                             loading="lazy"
                             onerror="this.parentElement.innerHTML='<div class=\'st-attachment\'><span class=\'material-icons-outlined\' style=\'font-size:18px;color:#9E8C7A;\'>broken_image</span><span style=\'font-size:13px;color:#9E8C7A;\'>Gagal memuat gambar</span></div>'">
                        <div style="padding:8px 12px;background:rgba(0,0,0,0.03);display:flex;align-items:center;justify-content:space-between;">
                            <div class="flex-1 min-w-0">
                                <p style="font-size:12px;color:#7A6E63;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $att->title }}</p>
                                @if($att->file_size)
                                    <p style="font-size:11px;color:#9E8C7A;margin:0;">{{ $att->humanFileSize() }}</p>
                                @endif
                            </div>
                            <div style="display:flex;gap:6px;margin-left:10px;">
                                <a href="{{ $att->url }}" target="_blank" class="st-icon-btn no-ajax" title="Preview" onclick="event.stopPropagation();">
                                    <span class="material-icons-outlined" style="font-size:18px;">visibility</span>
                                </a>
                                <a href="{{ $att->url }}" download="{{ $att->title }}" class="st-icon-btn no-ajax" title="Download" onclick="event.stopPropagation();">
                                    <span class="material-icons-outlined" style="font-size:18px;">download</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Other files with preview & download buttons --}}
                    <div class="st-attachment no-ajax">
                        <span class="material-icons-outlined" style="font-size:18px;color:#9E8C7A;flex-shrink:0;">
                            @if($isZip)
                                folder_zip
                            @else
                                {{ $att->type->icon() }}
                            @endif
                        </span>
                        <div class="flex-1 min-w-0">
                            <span style="font-size:13px;color:#4A3F35;display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $att->title ?? $att->url }}</span>
                            @if($att->file_size)
                                <span style="font-size:11px;color:#9E8C7A;">{{ $att->humanFileSize() }}</span>
                            @endif
                        </div>
                        <div style="display:flex;gap:6px;margin-left:10px;">
                            @if($isZip)
                                {{-- ZIP Preview Button --}}
                                <button type="button" 
                                    onclick="event.stopPropagation(); window.showZipFileManager('{{ addslashes($att->title) }}', '{{ route('attachments.preview', $att) }}');"
                                    class="st-icon-btn" 
                                    title="Preview">
                                    <span class="material-icons-outlined" style="font-size:18px;">visibility</span>
                                </button>
                            @else
                                {{-- Other files - open in new tab --}}
                                <a href="{{ $att->url }}" target="_blank" class="st-icon-btn no-ajax" title="Preview" onclick="event.stopPropagation();">
                                    <span class="material-icons-outlined" style="font-size:18px;">visibility</span>
                                </a>
                            @endif
                            {{-- Download Button --}}
                            <a href="{{ $att->url }}" download="{{ $att->title }}" class="st-icon-btn no-ajax" title="Download" onclick="event.stopPropagation();">
                                <span class="material-icons-outlined" style="font-size:18px;">download</span>
                            </a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif

    {{-- Comments Section --}}
    <div style="border-top:1px solid var(--neo-dark);padding:14px 16px;">
        {{-- Comments Container --}}
        <div x-data="{
            commentsLoaded: false,
            loadingComments: false,
            commentsOffset: 0,
            hasMoreComments: true,
            totalComments: {{ $post->comments()->whereNull('parent_id')->count() }},
            submitting: false
        }">
            {{-- Load Comments Button --}}
            <div x-show="!commentsLoaded && totalComments > 0" class="mb-4">
                <button @click="
                    loadingComments = true;
                    fetch('{{ route('classroom.comments.load', [$classroom, 'stream_posts', $post->id]) }}?limit=3&offset=0')
                        .then(res => res.json())
                        .then(data => {
                            document.getElementById('comments-container-{{ $post->id }}').innerHTML = data.html;
                            commentsLoaded = true;
                            commentsOffset = 3;
                            hasMoreComments = data.hasMore;
                            loadingComments = false;
                        });
                " class="st-load-comments-btn" :disabled="loadingComments">
                    <span x-show="!loadingComments" x-text="'Muat komentar (' + totalComments + ')'"></span>
                    <span x-show="loadingComments" class="flex items-center gap-2">
                        <svg class="animate-spin h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memuat komentar...
                    </span>
                </button>
            </div>

            <div id="comments-container-{{ $post->id }}" class="space-y-4 mb-4">
                {{-- Comments will be loaded here --}}
            </div>

            {{-- Load More Comments Button --}}
            <div x-show="commentsLoaded && hasMoreComments" class="mb-4">
                <button @click="
                    loadingComments = true;
                    fetch('{{ route('classroom.comments.load', [$classroom, 'stream_posts', $post->id]) }}?limit=3&offset=' + commentsOffset)
                        .then(res => res.json())
                        .then(data => {
                            document.getElementById('comments-container-{{ $post->id }}').insertAdjacentHTML('beforeend', data.html);
                            commentsOffset += 3;
                            hasMoreComments = data.hasMore;
                            loadingComments = false;
                        });
                " class="st-load-more-comments-btn" :disabled="loadingComments">
                    <span x-show="!loadingComments">Muat lebih banyak komentar</span>
                    <span x-show="loadingComments" class="flex items-center gap-2">
                        <svg class="animate-spin h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memuat...
                    </span>
                </button>
            </div>

            @can('commentOnStream', $classroom)
                <form @submit.prevent="
                    if (submitting) return;
                    submitting = true;
                    fetch($event.target.action, {
                        method: 'POST',
                        body: new FormData($event.target),
                        headers: { 'Accept': 'application/json' }
                    }).then(res => {
                        if (!res.ok) throw new Error('Network response was not ok');
                        return res.json();
                    }).then(data => {
                        if(data.success) {
                            let rc = document.getElementById('comments-container-{{ $post->id }}');
                            rc.insertAdjacentHTML('afterbegin', data.html);
                            $event.target.reset();
                            totalComments++;
                            if(!commentsLoaded) { commentsLoaded = true; }
                        }
                    }).catch(error => {
                        console.error('Comment post error:', error);
                    }).finally(() => {
                        submitting = false;
                    });
                " method="POST" action="{{ route('classroom.comments.store', $classroom) }}" class="flex items-center gap-2 mt-2">
                    @csrf
                    <input type="hidden" name="commentable_type" value="stream_posts">
                    <input type="hidden" name="commentable_id" value="{{ $post->id }}">
                    <div class="st-avatar" style="width:30px;height:30px;font-size:11px;">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <input type="text" name="content" placeholder="Tulis komentar..." required
                           class="st-comment-input"
                           :disabled="submitting">
                    <button type="submit" class="st-send-btn" :disabled="submitting">
                        <span x-show="!submitting" class="material-icons-outlined" style="font-size:17px;">send</span>
                        <svg x-show="submitting" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </form>
            @endcan
        </div>
    </div>
</div>
