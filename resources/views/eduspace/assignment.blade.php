<x-layouts.eduspace :user="$user" active="dashboard" title="{{ $assignment['title'] }}">
    <div class="mx-auto max-w-5xl">
        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-stone-500 hover:text-stone-950">Kembali ke dashboard</a>

        <section class="mt-4 rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                <div>
                    <p class="text-sm font-semibold text-red-700">{{ $assignment['deadline'] }}</p>
                    <h1 class="mt-2 text-2xl font-semibold">{{ $assignment['title'] }}</h1>
                    <p class="mt-2 max-w-2xl text-sm text-stone-600">{{ $assignment['summary'] }}</p>
                </div>
                <span class="w-fit rounded-md border border-stone-200 px-3 py-1.5 text-sm">{{ $submitted ? 'Sudah dikumpulkan' : 'Belum dikumpulkan' }}</span>
            </div>

            <div class="mt-6 rounded-lg border border-dashed border-stone-300 bg-stone-50 p-5">
                <form method="POST" action="{{ route('assignments.submit', $assignment['slug']) }}" class="grid gap-4 md:grid-cols-[1fr_auto] md:items-end">
                    @csrf
                    <label class="grid gap-2 text-sm font-medium">
                        File tugas
                        <input name="file_name" value="laporan-raka-uml.pdf" class="rounded-md border border-stone-300 bg-white px-3 py-2 outline-none ring-stone-950/10 focus:ring-4">
                    </label>
                    <button class="rounded-md bg-stone-950 px-5 py-2.5 text-sm font-semibold text-white hover:bg-stone-800">Submit</button>
                </form>
                @if($submitted)
                    <form method="POST" action="{{ route('assignments.undo', $assignment['slug']) }}" data-undo-form class="mt-3 hidden">
                        @csrf
                        <button class="rounded-md border border-stone-200 bg-white px-3 py-2 text-sm font-medium hover:bg-stone-50">Undo Submit</button>
                    </form>
                @endif
                <p class="mt-3 text-xs text-stone-500">Setelah submit, toast menyediakan grace period 10 detik untuk Undo.</p>
            </div>
        </section>

        <section class="mt-6 rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-stone-500">Contextual Micro-Forum</p>
                    <h2 class="text-xl font-semibold">Pertanyaan teratas</h2>
                </div>
                <span class="rounded-md bg-stone-100 px-3 py-1 text-xs font-medium">Tanpa downvote</span>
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
                                <div class="mt-3 rounded-md border border-stone-200 bg-stone-50 p-3 text-sm text-stone-700">
                                    <span class="font-semibold">Pinned answer:</span> {{ $thread['answer'] }}
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>

    @if($submitted)
        <div data-toast class="fixed bottom-5 right-5 z-50 w-[min(24rem,calc(100vw-2rem))] rounded-lg border border-stone-200 bg-white p-4 shadow-lg">
            <div class="font-semibold">Submit berhasil</div>
            <div class="mt-1 text-sm text-stone-600">Undo tersedia <span data-countdown>10</span> detik.</div>
            <button data-trigger-undo class="mt-3 rounded-md border border-stone-200 px-3 py-2 text-sm font-medium hover:bg-stone-50">Undo</button>
        </div>
    @endif
</x-layouts.eduspace>
