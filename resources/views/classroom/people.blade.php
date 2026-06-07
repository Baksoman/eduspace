<x-layouts.app :title="$classroom->name . ' - People'" :classroom="$classroom">

    <style>
        /* ── People Page ───────────────────────────── */
        .people-wrap {
            max-width: 48rem;
            margin: 0 auto;
            padding: 1.5rem;
        }

        .people-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #4A3F35;
            margin-bottom: 1.5rem;
        }

        /* ── Invite Card ───────────────────────────── */
        .neo-invite-card {
            background: var(--neo-base);
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 24px;
            box-shadow: 4px 4px 12px var(--neo-dark), -4px -4px 12px var(--neo-light);
        }

        .neo-invite-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #7A6E63;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            transition: color 0.2s ease;
        }
        .neo-invite-toggle:hover { color: #4A3F35; }
        .neo-invite-toggle .material-icons-outlined { font-size: 18px; }

        .neo-invite-form {
            margin-top: 14px;
            display: flex;
            align-items: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .neo-input-wrap {
            flex: 1;
            min-width: 160px;
        }

        .neo-input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 12px;
            border: none;
            outline: none;
            font-size: 13px;
            color: #4A3F35;
            background: var(--neo-base);
            box-shadow: inset 3px 3px 7px var(--neo-dark), inset -3px -3px 7px var(--neo-light);
            transition: box-shadow 0.2s ease;
        }
        .neo-input::placeholder { color: #B8A492; }
        .neo-input:focus {
            box-shadow: inset 4px 4px 9px var(--neo-dark), inset -4px -4px 9px var(--neo-light);
        }

        .neo-select {
            padding: 10px 14px;
            border-radius: 12px;
            border: none;
            outline: none;
            font-size: 13px;
            color: #4A3F35;
            background: var(--neo-base);
            box-shadow: inset 3px 3px 7px var(--neo-dark), inset -3px -3px 7px var(--neo-light);
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            padding-right: 32px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239E8C7A' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
        }

        .neo-btn-submit {
            padding: 10px 20px;
            border-radius: 12px;
            border: none;
            font-size: 13px;
            font-weight: 600;
            color: var(--neo-light);
            background: linear-gradient(135deg, var(--accent), var(--dark));
            cursor: pointer;
            box-shadow: 3px 3px 8px var(--neo-dark), -2px -2px 6px var(--neo-light);
            transition: box-shadow 0.2s ease, opacity 0.2s ease;
        }
        .neo-btn-submit:hover {
            box-shadow: 5px 5px 12px var(--neo-dark), -3px -3px 8px var(--neo-light);
            opacity: 0.92;
        }
        .neo-btn-submit:active {
            box-shadow: inset 3px 3px 7px rgba(0,0,0,0.2);
        }

        /* ── Section Header ────────────────────────── */
        .neo-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 10px;
            margin-bottom: 12px;
            border-bottom: none;
            position: relative;
        }
        .neo-section-head::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(to right, var(--neo-deeper), var(--neo-dark), transparent);
        }
        .neo-section-head h2 {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #9E8C7A;
        }
        .neo-section-count {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 26px;
            height: 22px;
            padding: 0 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            color: #7A6E63;
            background: var(--neo-base);
            box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
        }

        /* ── Member Group Container ────────────────── */
        .neo-member-group {
            background: var(--neo-base);
            border-radius: 16px;
            padding: 8px;
            box-shadow: inset 3px 3px 8px var(--neo-dark), inset -3px -3px 8px var(--neo-light);
        }

        /* ── Member Row ────────────────────────────── */
        .neo-member-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border-radius: 12px;
            transition: box-shadow 0.2s ease;
        }
        .neo-member-row:hover {
            box-shadow: 3px 3px 8px var(--neo-dark), -3px -3px 8px var(--neo-light);
        }

        .neo-member-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* ── Avatar ─────────────────────────────────── */
        .neo-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 3px 3px 7px var(--neo-dark), -2px -2px 5px var(--neo-light);
        }
        .neo-avatar--teacher {
            background: linear-gradient(135deg, #7C6FC4, #9B59B6);
            color: var(--neo-light);
        }
        .neo-avatar--student {
            background: linear-gradient(135deg, var(--neo-deeper), #9E8C7A);
            color: var(--neo-light);
        }

        .neo-member-name {
            font-size: 13px;
            font-weight: 600;
            color: #4A3F35;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .neo-member-email {
            font-size: 11px;
            color: #9E8C7A;
            margin-top: 1px;
        }

        /* ── Role Badge ─────────────────────────────── */
        .neo-role-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            background: var(--neo-base);
            color: #7A6E63;
            box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
            white-space: nowrap;
        }

        /* ── Muted Tag ──────────────────────────────── */
        .neo-muted-tag {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            font-size: 10px;
            font-weight: 600;
            color: #9E3B3B;
        }
        .neo-muted-tag .material-icons-outlined { font-size: 12px; }

        /* ── Action Buttons ─────────────────────────── */
        .neo-member-actions {
            display: flex;
            align-items: center;
            gap: 4px;
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        .neo-member-row:hover .neo-member-actions { opacity: 1; }

        .neo-action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            background: var(--neo-base);
            color: #9E8C7A;
            box-shadow: 2px 2px 6px var(--neo-dark), -2px -2px 6px var(--neo-light);
            transition: box-shadow 0.2s ease, color 0.2s ease;
        }
        .neo-action-btn .material-icons-outlined { font-size: 16px; }
        .neo-action-btn:hover {
            color: #4A3F35;
            box-shadow: 3px 3px 8px var(--neo-dark), -3px -3px 8px var(--neo-light);
        }
        .neo-action-btn:active {
            box-shadow: inset 2px 2px 5px var(--neo-dark), inset -2px -2px 5px var(--neo-light);
        }
        .neo-action-btn--danger:hover { color: #9E3B3B; }
    </style>

    <div class="people-wrap">
        <h1 class="people-title">People</h1>

        {{-- Invite Member (teacher only) --}}
        @if($membership->isTeacherOrCoTeacher())
            <div class="neo-invite-card" x-data="{ open: false }">
                <button @click="open = !open" class="neo-invite-toggle">
                    <span class="material-icons-outlined">person_add</span>
                    Undang Anggota
                </button>
                <form x-show="open" x-transition
                    class="neo-invite-form"
                    method="POST"
                    action="{{ route('classroom.members.invite', $classroom) }}"
                    @submit.prevent="
                        window.loadingBar?.start();
                        fetch($event.target.action, {
                            method: 'POST',
                            body: new FormData($event.target)
                        }).then(res => {
                            if(res.ok) { window.location.reload(); window.loadingBar?.complete(); }
                            else throw new Error('Failed');
                        }).catch(() => {
                            window.loadingBar?.error();
                            Toastify({ text: 'Gagal mengundang anggota', duration: 3000, gravity: 'top', position: 'right', style: { background: '#9E3B3B', borderRadius: '10px' } }).showToast();
                        });
                    ">
                    @csrf
                    <div class="neo-input-wrap">
                        <input type="email" name="email" required placeholder="Alamat email" class="neo-input">
                    </div>
                    <select name="role" class="neo-select">
                        <option value="student">Siswa</option>
                        <option value="co_teacher">Co-Teacher</option>
                    </select>
                    <button type="submit" class="neo-btn-submit">Undang</button>
                </form>
            </div>
        @endif

        {{-- Teachers --}}
        <section class="mb-8">
            <div class="neo-section-head">
                <h2>Teachers</h2>
                <span class="neo-section-count">{{ $teachers->count() }}</span>
            </div>
            <div class="neo-member-group">
                @foreach($teachers as $member)
                    <div class="neo-member-row">
                        <div class="neo-member-info">
                            <div class="neo-avatar neo-avatar--teacher">
                                {{ $member->user->initials() }}
                            </div>
                            <div>
                                <p class="neo-member-name">{{ $member->user->name }}</p>
                                <p class="neo-member-email">{{ $member->user->email }}</p>
                            </div>
                        </div>
                        <span class="neo-role-badge">{{ $member->role->label() }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Students --}}
        <section>
            <div class="neo-section-head">
                <h2>Students</h2>
                <span class="neo-section-count">{{ $students->count() }}</span>
            </div>
            <div class="neo-member-group">
                @foreach($students as $member)
                    <div class="neo-member-row group">
                        <div class="neo-member-info">
                            <div class="neo-avatar neo-avatar--student">
                                {{ $member->user->initials() }}
                            </div>
                            <div>
                                <p class="neo-member-name">
                                    {{ $member->user->name }}
                                    @if($member->is_muted)
                                        <span class="neo-muted-tag">
                                            <span class="material-icons-outlined">volume_off</span>
                                            Muted
                                        </span>
                                    @endif
                                </p>
                                <p class="neo-member-email">{{ $member->user->email }}</p>
                            </div>
                        </div>

                        @if($membership->isTeacherOrCoTeacher())
                            <div class="neo-member-actions">
                                {{-- Mute / Unmute --}}
                                <form method="POST"
                                    action="{{ route('classroom.members.mute', [$classroom, $member->user]) }}"
                                    @submit.prevent="
                                        window.loadingBar?.start();
                                        fetch($event.target.action, {
                                            method: 'POST',
                                            body: new FormData($event.target)
                                        }).then(res => {
                                            if(res.ok) { window.location.reload(); window.loadingBar?.complete(); }
                                            else throw new Error('Failed');
                                        }).catch(() => {
                                            window.loadingBar?.error();
                                            Toastify({ text: 'Gagal mengubah status mute', duration: 3000, gravity: 'top', position: 'right', style: { background: '#9E3B3B', borderRadius: '10px' } }).showToast();
                                        });
                                    ">
                                    @csrf
                                    <button type="submit" class="neo-action-btn"
                                        title="{{ $member->is_muted ? 'Unmute' : 'Mute' }}">
                                        <span class="material-icons-outlined">
                                            {{ $member->is_muted ? 'volume_up' : 'volume_off' }}
                                        </span>
                                    </button>
                                </form>

                                {{-- Remove --}}
                                @if(!$classroom->isOwner($member->user))
                                    <form method="POST"
                                        action="{{ route('classroom.members.remove', [$classroom, $member->user]) }}"
                                        @submit.prevent="
                                            if(!confirm('Yakin ingin mengeluarkan anggota ini?')) return;
                                            window.loadingBar?.start();
                                            fetch($event.target.action, {
                                                method: 'POST',
                                                body: new FormData($event.target)
                                            }).then(res => {
                                                if(res.ok) {
                                                    $el.closest('.neo-member-row').remove();
                                                    window.loadingBar?.complete();
                                                    Toastify({ text: 'Anggota berhasil dikeluarkan', duration: 3000, gravity: 'top', position: 'right', style: { background: '#5A7A5A', borderRadius: '10px' } }).showToast();
                                                } else throw new Error('Failed');
                                            }).catch(() => {
                                                window.loadingBar?.error();
                                                Toastify({ text: 'Gagal mengeluarkan anggota', duration: 3000, gravity: 'top', position: 'right', style: { background: '#9E3B3B', borderRadius: '10px' } }).showToast();
                                            });
                                        ">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="neo-action-btn neo-action-btn--danger" title="Keluarkan">
                                            <span class="material-icons-outlined">person_remove</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>

</x-layouts.app>