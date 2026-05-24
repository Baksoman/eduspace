<x-layouts.eduspace :user="$user" active="group" title="Group Hub">
    <div class="mx-auto max-w-6xl">
        <header class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm text-stone-500">Collaborative Group Hub</p>
                <h1 class="text-2xl font-semibold">{{ $group['name'] }}</h1>
                <p class="mt-2 text-sm text-stone-600">Progress dihitung dari checklist sub-task yang selesai beserta bukti file.</p>
            </div>
            <button class="rounded-md bg-stone-950 px-4 py-2.5 text-sm font-semibold text-white hover:bg-stone-800">Submit Final Group Project</button>
        </header>

        <section class="mt-6 grid gap-5 lg:grid-cols-[1fr_360px]">
            <div class="grid gap-4">
                @foreach($group['members'] as $member)
                    @php($percent = (int) round(($member['done'] / $member['total']) * 100))
                    <article class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-3">
                                    <h2 class="font-semibold">{{ $member['name'] }}</h2>
                                    <span class="text-sm text-stone-500">{{ $member['done'] }}/{{ $member['total'] }} sub-task</span>
                                </div>
                                <div class="mt-3 h-2 rounded-full bg-stone-100">
                                    <div class="h-2 rounded-full {{ $percent === 0 ? 'bg-red-700' : ($percent === 100 ? 'bg-green-700' : 'bg-yellow-700') }}" style="width: {{ $percent }}%"></div>
                                </div>
                                <div class="mt-2 text-sm text-stone-500">{{ $percent }}% selesai {{ $member['file'] ? '- bukti: '.$member['file'] : '- belum ada bukti file' }}</div>
                            </div>
                            @if($member['id'] === 'bayu')
                                <form method="POST" action="{{ route('groups.nudge', ['group' => 'inventaris', 'member' => 'bayu']) }}">
                                    @csrf
                                    <button class="rounded-md border border-stone-300 px-4 py-2 text-sm font-semibold hover:bg-stone-50">One-Click Gentle Nudge</button>
                                </form>
                            @endif
                        </div>
                        @if(($nudges[$member['id']] ?? 0) > 0)
                            <div class="mt-4 rounded-md bg-stone-100 px-3 py-2 text-sm text-stone-700">
                                Nudge terkirim {{ $nudges[$member['id']] }} kali minggu ini.
                                @if(($nudges[$member['id']] ?? 0) >= 3)
                                    <button class="ml-2 rounded-md bg-stone-950 px-3 py-1.5 text-xs font-semibold text-white">Eskalasi ke Pengajar</button>
                                @endif
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>

            <aside class="grid gap-5">
                <section class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold">Shared Sandbox</h2>
                    <div class="mt-4 grid gap-2">
                        @foreach($group['files'] as $file)
                            <div class="rounded-md border border-stone-200 px-3 py-2 text-sm">{{ $file }}</div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold">Embedded Group Thread</h2>
                    <div class="mt-4 grid gap-3 text-sm">
                        <div class="rounded-md bg-stone-100 p-3"><strong>Dimas:</strong> Front-end saya, laporan Rara, database Bayu.</div>
                        <div class="rounded-md bg-stone-100 p-3"><strong>Rara:</strong> Setuju, saya pakai template minggu 4.</div>
                    </div>
                </section>
            </aside>
        </section>

        <section class="mt-6 rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-stone-500">Forum Kontekstual</p>
                    <h2 class="text-xl font-semibold">Cek pertanyaan sebelum membuat thread baru</h2>
                </div>
            </div>
            <div class="mt-5 grid gap-4">
                @foreach($threads as $key => $thread)
                    <article class="rounded-lg border border-stone-200 p-4">
                        <div class="flex gap-4">
                            <form method="POST" action="{{ route('forum.upvote', $key) }}">
                                @csrf
                                <button class="grid min-w-16 place-items-center rounded-md border border-stone-200 px-2 py-2 text-sm font-semibold hover:bg-stone-50">
                                    <span>Upvote</span>
                                    <span>{{ $thread['votes'] + (isset($upvoted[$key]) ? 1 : 0) }}</span>
                                </button>
                            </form>
                            <div>
                                <h3 class="font-semibold">{{ $thread['title'] }}</h3>
                                <p class="mt-1 text-sm text-stone-500">Ditanya oleh {{ $thread['author'] }}</p>
                                <div class="mt-3 rounded-md border border-stone-200 bg-stone-50 p-3 text-sm text-stone-700">{{ $thread['answer'] }}</div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.eduspace>
