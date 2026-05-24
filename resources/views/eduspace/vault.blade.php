<x-layouts.eduspace :user="$user" active="vault" title="Auto-Vault">
    <div class="mx-auto max-w-6xl">
        <header>
            <p class="text-sm text-stone-500">Auto-Vault</p>
            <h1 class="text-2xl font-semibold">Materi tersusun otomatis</h1>
            <p class="mt-2 max-w-2xl text-sm text-stone-600">Filter folder visual berdasarkan mata kuliah dan minggu. File ZIP bisa diperiksa tanpa meninggalkan browser.</p>
        </header>

        <section class="mt-6 grid gap-5 lg:grid-cols-[320px_1fr]">
            <aside class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                <div class="text-sm font-semibold">Folder Cerdas</div>
                <div class="mt-4 grid gap-2">
                    <button data-filter-course="Rekayasa Perangkat Lunak" class="rounded-md bg-stone-950 px-3 py-2 text-left text-sm font-medium text-white">Rekayasa Perangkat Lunak</button>
                    <button data-filter-course="Metode Numerik" class="rounded-md border border-stone-200 px-3 py-2 text-left text-sm font-medium hover:bg-stone-50">Metode Numerik</button>
                </div>
                <div class="mt-5 text-xs font-semibold uppercase text-stone-500">Minggu / Topik</div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <button data-filter-week="Minggu 5" class="rounded-md border border-stone-200 px-3 py-1.5 text-sm">Minggu 5</button>
                    <button data-filter-week="Minggu 3" class="rounded-md border border-stone-200 px-3 py-1.5 text-sm">Minggu 3</button>
                </div>
            </aside>

            <div class="grid gap-4">
                @foreach($files as $file)
                    <article data-vault-file data-course="{{ $file['course'] }}" data-week="{{ $file['week'] }}" class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                            <div>
                                <div class="text-xs font-semibold uppercase text-stone-500">{{ $file['course'] }} / {{ $file['week'] }}</div>
                                <h2 class="mt-1 text-lg font-semibold">{{ $file['name'] }}</h2>
                                <p class="mt-2 text-sm text-stone-600">Universal File Preview membaca struktur arsip dan kode ringan langsung di halaman ini.</p>
                            </div>
                            <button data-open-panel="preview-{{ $file['id'] }}" class="rounded-md bg-stone-950 px-4 py-2 text-sm font-semibold text-white hover:bg-stone-800">Preview ZIP</button>
                        </div>

                        <div id="preview-{{ $file['id'] }}" class="mt-5 hidden rounded-lg border border-stone-200 bg-stone-950 p-4 text-stone-100">
                            <div class="grid gap-4 lg:grid-cols-[260px_1fr]">
                                <div>
                                    <div class="text-xs font-semibold uppercase text-stone-400">Isi Arsip</div>
                                    <div class="mt-3 grid gap-2">
                                        @foreach($file['children'] as $child)
                                            <div class="rounded-md bg-white/5 px-3 py-2 text-sm">{{ $child }}</div>
                                        @endforeach
                                    </div>
                                </div>
                                <pre class="overflow-auto rounded-md bg-black/30 p-4 text-sm leading-6"><code>{{ $file['preview'] }}</code></pre>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.eduspace>
