@props(['comment', 'classroom', 'level' => 0, 'showReplies' => false])

@php
    $userVote = null;
    if (auth()->check()) {
        $userVote = $comment->votes->where('user_id', auth()->id())->first();
    }
    $isUpvoted = $userVote && $userVote->is_upvote;
    $isDownvoted = $userVote && !$userVote->is_upvote;
@endphp

<div class="flex gap-3 mb-4 w-full" x-data="{ 
        isUpvoted: {{ $isUpvoted ? 'true' : 'false' }},
        isDownvoted: {{ $isDownvoted ? 'true' : 'false' }},
        upvotesCount: {{ ($comment->upvotes_count ?? 0) - ($comment->downvotes_count ?? 0) }},
        showReplyForm: false,
        submittingVote: false,
        submittingReply: false,
        repliesLoaded: false,
        loadingReplies: false,
        repliesOffset: 0,
        hasMoreReplies: {{ $comment->replies_count > 3 ? 'true' : 'false' }},
        totalReplies: {{ $comment->replies_count ?? 0 }}
    }">

    {{-- Vote Column --}}
    <div class="flex flex-col items-center shrink-0 w-10 gap-0.5">

        {{-- Upvote --}}
        <form @submit.prevent="
            if (submittingVote) return;
            submittingVote = true;
            fetch($event.target.action, {
                method: 'POST',
                body: new FormData($event.target),
                headers: { 'Accept': 'application/json' }
            }).then(res => res.json()).then(data => {
                if(data.success) {
                    isUpvoted = data.is_upvoted;
                    isDownvoted = data.is_downvoted;
                    upvotesCount = data.upvotes_count - data.downvotes_count;
                }
            }).finally(() => submittingVote = false);
        " method="POST" action="{{ route('classroom.comments.vote', [$classroom, $comment]) }}">
            @csrf
            <input type="hidden" name="is_upvote" value="1">
            <button type="submit" class="cmt-vote-btn cmt-upvote"
                    :class="isUpvoted ? 'cmt-voted-up' : ''"
                    :disabled="submittingVote"
                    title="Upvote">
                <svg class="cmt-arrow-hollow" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="18 15 12 9 6 15"></polyline>
                </svg>
                <svg class="cmt-arrow-fill" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="none">
                    <polygon points="12,7 20,17 4,17"></polygon>
                </svg>
            </button>
        </form>

        {{-- Score --}}
        <span class="text-xs font-bold leading-none"
              :class="upvotesCount > 0 ? 'cmt-score-pos' : (upvotesCount < 0 ? 'cmt-score-neg' : 'cmt-score-neu')"
              x-text="upvotesCount">
        </span>

        {{-- Downvote --}}
        <form @submit.prevent="
            if (submittingVote) return;
            submittingVote = true;
            fetch($event.target.action, {
                method: 'POST',
                body: new FormData($event.target),
                headers: { 'Accept': 'application/json' }
            }).then(res => res.json()).then(data => {
                if(data.success) {
                    isUpvoted = data.is_upvoted;
                    isDownvoted = data.is_downvoted;
                    upvotesCount = data.upvotes_count - data.downvotes_count;
                }
            }).finally(() => submittingVote = false);
        " method="POST" action="{{ route('classroom.comments.vote', [$classroom, $comment]) }}">
            @csrf
            <input type="hidden" name="is_upvote" value="0">
            <button type="submit" class="cmt-vote-btn cmt-downvote"
                    :class="isDownvoted ? 'cmt-voted-down' : ''"
                    :disabled="submittingVote"
                    title="Downvote">
                <svg class="cmt-arrow-hollow" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
                <svg class="cmt-arrow-fill" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="none">
                    <polygon points="12,17 4,7 20,7"></polygon>
                </svg>
            </button>
        </form>
    </div>

    {{-- Comment Body --}}
    <div class="flex-1 min-w-0">
        <div class="cmt-card" :class="isUpvoted ? 'cmt-card--upvoted' : ''">

            {{-- Header --}}
            <div class="flex items-center gap-2 mb-2">
                <div class="cmt-avatar">{{ mb_strtoupper(mb_substr($comment->author->name, 0, 1)) }}</div>
                <span class="font-semibold text-sm" style="color:#4A3F35;">{{ $comment->author->name }}</span>
                <span class="text-xs" style="color:#9E8C7A;" title="{{ $comment->created_at }}">
                    · {{ $comment->created_at->diffForHumans() }}
                </span>
                @if($comment->is_private)
                    <span class="cmt-private-badge">Private</span>
                @endif
                @can('delete', [$comment, $classroom])
                <form @submit.prevent="
                    if(!confirm('Yakin ingin menghapus komentar ini?')) return;
                    window.loadingBar.start();
                    fetch($event.target.action, {
                        method: 'POST',
                        body: new FormData($event.target)
                    }).then(res => {
                        if(res.ok) {
                            $el.closest('.flex.gap-3.mb-4').remove();
                            window.loadingBar.complete();
                            Toastify({ text: 'Komentar berhasil dihapus', duration: 3000, gravity: 'top', position: 'right', style: { background: 'linear-gradient(to right, #00b09b, #96c93d)' } }).showToast();
                        } else {
                            throw new Error('Failed');
                        }
                    }).catch(() => {
                        window.loadingBar.error();
                        Toastify({ text: 'Gagal menghapus komentar', duration: 3000, gravity: 'top', position: 'right', style: { background: 'linear-gradient(to right, #ff416c, #ff4b2b)' } }).showToast();
                    });
                " method="POST" action="{{ route('classroom.comments.destroy', [$classroom, $comment]) }}" class="ml-auto">
                    @csrf @method('DELETE')
                    <button type="submit" class="cmt-delete-btn" title="Hapus Komentar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6l-1 14H6L5 6"></path>
                            <path d="M10 11v6M14 11v6M9 6V4h6v2"></path>
                        </svg>
                    </button>
                </form>
                @endcan
            </div>

            {{-- Content --}}
            <p class="text-sm whitespace-pre-line leading-relaxed" style="color:#4A3F35;">{{ $comment->content }}</p>

            {{-- Actions --}}
            <div class="mt-2 flex items-center gap-3">
                <button @click="showReplyForm = !showReplyForm" class="cmt-reply-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    </svg>
                    Balas
                </button>
                
                @if($comment->replies_count > 0 && $level === 0)
                    <button @click="
                        if (!repliesLoaded) {
                            loadingReplies = true;
                            fetch('{{ route('classroom.comments.replies', [$classroom, $comment]) }}?limit=3&offset=0')
                                .then(res => res.json())
                                .then(data => {
                                    document.getElementById('replies-{{ $comment->id }}').innerHTML = data.html;
                                    repliesLoaded = true;
                                    repliesOffset = 3;
                                    hasMoreReplies = data.hasMore;
                                    loadingReplies = false;
                                });
                        } else {
                            repliesLoaded = false;
                        }
                    " class="cmt-load-replies-btn">
                        <span x-show="!loadingReplies" x-text="repliesLoaded ? 'Sembunyikan balasan' : 'Muat balasan (' + totalReplies + ')'"></span>
                        <span x-show="loadingReplies">Memuat...</span>
                    </button>
                @endif
            </div>
        </div>

        {{-- Reply Form --}}
        <div x-show="showReplyForm"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="mt-2 mb-3" style="display:none;">
            <form @submit.prevent="
                if (submittingReply) return;
                submittingReply = true;
                fetch($event.target.action, {
                    method: 'POST',
                    body: new FormData($event.target),
                    headers: { 'Accept': 'application/json' }
                }).then(res => res.json()).then(data => {
                    if(data.success) {
                        let rc = document.getElementById('replies-{{ $comment->id }}');
                        if (!rc) {
                            rc = document.createElement('div');
                            rc.id = 'replies-{{ $comment->id }}';
                            rc.className = 'mt-3 cmt-replies-indent pl-4';
                            $event.target.closest('.flex-1').appendChild(rc);
                        }
                        rc.insertAdjacentHTML('beforeend', data.html);
                        showReplyForm = false;
                        $event.target.reset();
                    }
                }).finally(() => submittingReply = false);
            " method="POST" action="{{ route('classroom.comments.store', $classroom) }}" class="flex flex-col gap-2">
                @csrf
                <input type="hidden" name="commentable_type" value="{{ $comment->commentable_type }}">
                <input type="hidden" name="commentable_id" value="{{ $comment->commentable_id }}">
                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                <input type="hidden" name="is_private" value="{{ $comment->is_private ? '1' : '0' }}">
                <textarea name="content" rows="2" placeholder="Tulis balasan Anda..." required
                    class="cmt-textarea"
                    :disabled="submittingReply"></textarea>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="showReplyForm = false" class="cmt-btn-cancel" :disabled="submittingReply">Batal</button>
                    <button type="submit" class="cmt-btn-submit" :disabled="submittingReply">
                        <span x-show="!submittingReply">Kirim</span>
                        <span x-show="submittingReply" class="flex items-center gap-1">
                            <svg class="animate-spin h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Mengirim...</span>
                        </span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Nested Replies --}}
        <div id="replies-{{ $comment->id }}" class="mt-3 cmt-replies-indent pl-4" x-show="repliesLoaded" style="display:none;">
            {{-- Replies will be loaded here --}}
        </div>
        
        {{-- Load More Replies Button --}}
        <div x-show="repliesLoaded && hasMoreReplies" class="mt-2 pl-4">
            <button @click="
                loadingReplies = true;
                fetch('{{ route('classroom.comments.replies', [$classroom, $comment]) }}?limit=3&offset=' + repliesOffset)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('replies-{{ $comment->id }}').insertAdjacentHTML('beforeend', data.html);
                        repliesOffset += 3;
                        hasMoreReplies = data.hasMore;
                        loadingReplies = false;
                    });
            " class="cmt-load-more-btn" :disabled="loadingReplies">
                <span x-show="!loadingReplies">Muat lebih banyak balasan</span>
                <span x-show="loadingReplies">Memuat...</span>
            </button>
        </div>
    </div>
</div>

@once
<style>
/* ── Comment Thread (prefix: cmt-) ─────────────────────────────── */
/* Semua token mengikuti --neo-base/light/dark/deeper dari layout   */

.cmt-vote-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    border: none;
    background: var(--neo-base);
    box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
    cursor: pointer;
    color: #9E8C7A;
    transition: box-shadow 0.18s ease, color 0.18s ease, transform 0.12s ease;
    position: relative;
}

/* hollow default, fill hidden */
.cmt-vote-btn .cmt-arrow-hollow { display: block; }
.cmt-vote-btn .cmt-arrow-fill   { display: none; }

/* hover or active: swap to fill */
.cmt-vote-btn:hover .cmt-arrow-hollow,
.cmt-vote-btn.cmt-voted-up .cmt-arrow-hollow,
.cmt-vote-btn.cmt-voted-down .cmt-arrow-hollow { display: none; }
.cmt-vote-btn:hover .cmt-arrow-fill,
.cmt-vote-btn.cmt-voted-up .cmt-arrow-fill,
.cmt-vote-btn.cmt-voted-down .cmt-arrow-fill   { display: block; }

.cmt-vote-btn:hover {
    box-shadow: 4px 4px 10px var(--neo-dark), -4px -4px 10px var(--neo-light);
}
.cmt-vote-btn:active {
    box-shadow: inset 2px 2px 5px var(--neo-dark), inset -2px -2px 5px var(--neo-light);
    transform: scale(0.95);
}

/* upvote states */
.cmt-upvote:hover         { color: #B87040; }
.cmt-upvote.cmt-voted-up  {
    color: #B87040;
    box-shadow: inset 2px 2px 6px var(--neo-dark), inset -2px -2px 5px var(--neo-light);
}

/* downvote states */
.cmt-downvote:hover           { color: #7A6E9A; }
.cmt-downvote.cmt-voted-down  {
    color: #7A6E9A;
    box-shadow: inset 2px 2px 6px var(--neo-dark), inset -2px -2px 5px var(--neo-light);
}

/* score */
.cmt-score-pos { color: #8A6840; }
.cmt-score-neg { color: #7A6E9A; }
.cmt-score-neu { color: #9E8C7A; }

/* card */
.cmt-card {
    background: var(--neo-base);
    border-radius: 14px;
    padding: 12px 14px;
    box-shadow: 4px 4px 10px var(--neo-dark), -4px -4px 10px var(--neo-light);
    border: 1px solid rgba(184,164,146,0.3);
    transition: box-shadow 0.2s ease;
}
.cmt-card--upvoted {
    box-shadow: 5px 5px 12px var(--neo-dark), -4px -4px 10px var(--neo-light);
    border-color: var(--neo-deeper);
}

/* avatar */
.cmt-avatar {
    width: 26px;
    height: 26px;
    border-radius: 8px;
    background: var(--neo-deeper);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: 700;
    color: var(--neo-light);
    flex-shrink: 0;
    box-shadow: 2px 2px 5px var(--neo-dark), -1px -1px 4px var(--neo-light);
}

/* private badge */
.cmt-private-badge {
    font-size: 9px;
    background: var(--neo-base);
    color: #9E3B3B;
    padding: 2px 6px;
    border-radius: 6px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    box-shadow: 2px 2px 4px var(--neo-dark), -1px -1px 3px var(--neo-light);
}

/* delete */
.cmt-delete-btn {
    display: flex;
    align-items: center;
    background: none;
    border: none;
    cursor: pointer;
    color: #B8A492;
    padding: 3px;
    border-radius: 6px;
    transition: color 0.15s ease, background 0.15s ease;
}
.cmt-delete-btn:hover { color: #9E3B3B; background: var(--neo-base); }

/* reply button */
.cmt-reply-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 11px;
    font-weight: 600;
    color: #9E8C7A;
    padding: 3px 8px;
    border-radius: 6px;
    letter-spacing: 0.02em;
    transition: color 0.15s ease, box-shadow 0.15s ease;
}
.cmt-reply-btn:hover {
    color: #4A3F35;
    box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
}

/* load replies button */
.cmt-load-replies-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 11px;
    font-weight: 600;
    color: #7A6A5A;
    padding: 3px 8px;
    border-radius: 6px;
    letter-spacing: 0.02em;
    transition: color 0.15s ease, box-shadow 0.15s ease;
}
.cmt-load-replies-btn:hover {
    color: #4A3F35;
    box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
}

/* load more button */
.cmt-load-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: var(--neo-base);
    border: none;
    cursor: pointer;
    font-size: 11px;
    font-weight: 600;
    color: #7A6A5A;
    padding: 5px 12px;
    border-radius: 8px;
    box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
    transition: box-shadow 0.15s ease, color 0.15s ease;
}
.cmt-load-more-btn:hover {
    color: #4A3F35;
    box-shadow: 4px 4px 10px var(--neo-dark), -4px -4px 10px var(--neo-light);
}
.cmt-load-more-btn:active {
    box-shadow: inset 2px 2px 5px var(--neo-dark), inset -2px -2px 5px var(--neo-light);
}
.cmt-load-more-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

/* textarea */
.cmt-textarea {
    width: 100%;
    padding: 9px 12px;
    background: var(--neo-base);
    border: 1px solid var(--neo-dark);
    border-radius: 10px;
    font-size: 13px;
    color: #4A3F35;
    resize: none;
    outline: none;
    box-shadow: inset 3px 3px 7px var(--neo-dark), inset -2px -2px 6px var(--neo-light);
    transition: border-color 0.2s ease;
    font-family: inherit;
}
.cmt-textarea:focus { border-color: var(--neo-deeper); }
.cmt-textarea::placeholder { color: #B8A492; }

/* cancel */
.cmt-btn-cancel {
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 600;
    color: #7A6E63;
    background: var(--neo-base);
    border: none;
    border-radius: 8px;
    cursor: pointer;
    box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
    transition: box-shadow 0.15s ease;
}
.cmt-btn-cancel:hover {
    box-shadow: 4px 4px 10px var(--neo-dark), -4px -4px 10px var(--neo-light);
}
.cmt-btn-cancel:active {
    box-shadow: inset 2px 2px 5px var(--neo-dark), inset -2px -2px 5px var(--neo-light);
}

/* submit */
.cmt-btn-submit {
    padding: 5px 14px;
    font-size: 12px;
    font-weight: 600;
    color: var(--neo-light);
    background: #7A6A5A;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    box-shadow: 3px 3px 7px var(--neo-dark), -2px -2px 5px var(--neo-light);
    transition: box-shadow 0.15s ease, background 0.15s ease;
}
.cmt-btn-submit:hover { background: #6A5A4A; }
.cmt-btn-submit:active {
    box-shadow: inset 2px 2px 5px #5A4A3A, inset -1px -1px 3px var(--neo-light);
    transform: scale(0.98);
}
.cmt-btn-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

/* cancel */
.cmt-btn-cancel:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

/* vote button disabled */
.cmt-vote-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

/* nested indent */
.cmt-replies-indent {
    border-left: 2px solid var(--neo-dark);
    opacity-on-hover: 0.7;
}
</style>
@endonce