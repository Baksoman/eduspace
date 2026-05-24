<x-layouts.eduspace :user="$user" :upcoming="$upcoming" active="dashboard" title="Zen Dashboard">
    <div class="mx-auto max-w-6xl">
        <header class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm text-stone-500">Beranda siswa</p>
                <h1 class="text-2xl font-semibold">Halo, {{ $user['name'] }}</h1>
            </div>
            <button data-open-panel="notifications" class="inline-flex w-fit items-center gap-2 rounded-md border border-stone-200 bg-white px-3 py-2 text-sm font-medium hover:bg-stone-50">
                <span class="size-2 rounded-full bg-stone-950"></span>
                Smart Notification Hub
            </button>
        </header>

        <section class="mt-6 grid gap-5 lg:grid-cols-[320px_1fr]">
            <div class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                <div class="mx-auto grid size-48 place-items-center rounded-full" style="background: conic-gradient({{ $progress === 100 ? '#15803d' : '#a16207' }} {{ $progress }}%, #e7e5e4 0);">
                    <div class="grid size-36 place-items-center rounded-full bg-white text-center">
                        <div>
                            <div class="text-4xl font-semibold">{{ $progress }}%</div>
                            <div class="mt-1 text-xs text-stone-500">Selesai minggu ini</div>
                        </div>
                    </div>
                </div>
                <p class="mt-5 text-center text-sm text-stone-600">Progress dihitung dari tugas yang benar-benar dikumpulkan.</p>
            </div>

            <article class="rounded-lg border {{ $submitted ? 'border-stone-200 bg-white' : 'border-red-200 bg-red-50' }} p-6 shadow-sm">
                <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm font-semibold {{ $submitted ? 'text-green-700' : 'text-red-700' }}">{{ $submitted ? 'Sudah aman' : $assignment['deadline'].' Deadline' }}</p>
                        <h2 class="mt-2 text-2xl font-semibold">{{ $assignment['title'] }}</h2>
                        <p class="mt-2 max-w-2xl text-sm text-stone-600">{{ $assignment['summary'] }}</p>
                        <div class="mt-4 flex flex-wrap gap-2 text-xs">
                            <span class="rounded-md border border-stone-200 bg-white px-2 py-1">{{ $assignment['course'] }}</span>
                            <span class="rounded-md border border-stone-200 bg-white px-2 py-1">{{ $submitted ? 'Status: sudah dikumpulkan' : 'Status: belum dikumpulkan' }}</span>
                        </div>
                    </div>
                    <a href="{{ route('assignments.show', $assignment['slug']) }}" class="rounded-md bg-stone-950 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-stone-800">Buka Tugas</a>
                </div>
            </article>
        </section>

        <section id="notifications" class="mt-6 hidden rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap gap-2">
                <button data-tab-target="required" class="rounded-md bg-stone-950 px-3 py-2 text-sm font-medium text-white">Wajib Dikerjakan</button>
                <button data-tab-target="info" class="rounded-md border border-stone-200 px-3 py-2 text-sm font-medium">Informasi Lainnya</button>
            </div>
            <div data-tab-panel="required" class="mt-4 grid gap-3">
                <a href="{{ route('assignments.show', $assignment['slug']) }}" class="rounded-md border border-stone-200 p-4 hover:bg-stone-50">
                    <div class="font-medium">{{ $assignment['title'] }}</div>
                    <div class="text-sm text-stone-500">{{ $assignment['deadline'] }} - {{ $submitted ? 'sudah dikumpulkan' : 'belum dikumpulkan' }}</div>
                </a>
                <div class="rounded-md border border-stone-200 p-4">
                    <div class="font-medium">Kuis RPL</div>
                    <div class="text-sm text-stone-500">28 Mei 2026 - belum dibuka</div>
                </div>
            </div>
            <div data-tab-panel="info" class="mt-4 hidden rounded-md border border-stone-200 p-4 text-sm text-stone-600">
                Materi baru minggu 5 tersedia di Auto-Vault dan komentar forum sudah diperbarui.
            </div>
        </section>
    </div>
</x-layouts.eduspace>
