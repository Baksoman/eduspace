<x-layouts.eduspace :user="$user" active="materials" title="Bank Materi">
    <div class="mx-auto max-w-5xl">
        <header>
            <p class="text-sm text-stone-500">Zero-Effort Categorization</p>
            <h1 class="text-2xl font-semibold">Bank Materi</h1>
            <p class="mt-2 max-w-2xl text-sm text-stone-600">AI memberi tebakan awal, dosen wajib bisa mengoreksi sebelum publish.</p>
        </header>

        <section class="mt-6 rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <div class="rounded-lg border border-dashed border-stone-300 bg-stone-50 p-6">
                <div class="text-sm font-semibold">Upload file revisi</div>
                <p class="mt-1 text-sm text-stone-500">Simulasi file: Metnumuts24_1.pdf</p>
            </div>

            <div class="mt-6 rounded-lg border border-yellow-200 bg-yellow-50 p-5">
                <div class="text-sm font-semibold text-yellow-900">AI menebak: Rekayasa Perangkat Lunak - Minggu 4</div>
                <p class="mt-1 text-sm text-yellow-800">Nama file berantakan, cek manual sebelum menyimpan.</p>
            </div>

            <form method="POST" action="{{ route('lecturer.materials.publish') }}" class="mt-6 grid gap-4">
                @csrf
                <input type="hidden" name="file_name" value="Metnumuts24_1.pdf">
                <div class="grid gap-4 md:grid-cols-3">
                    <label class="grid gap-2 text-sm font-medium">
                        Mata kuliah
                        <select name="course" class="rounded-md border border-stone-300 bg-white px-3 py-2 outline-none ring-stone-950/10 focus:ring-4">
                            <option>Metode Numerik</option>
                            <option>Rekayasa Perangkat Lunak</option>
                        </select>
                    </label>
                    <label class="grid gap-2 text-sm font-medium">
                        Minggu
                        <select name="week" class="rounded-md border border-stone-300 bg-white px-3 py-2 outline-none ring-stone-950/10 focus:ring-4">
                            <option>UTS</option>
                            <option>Minggu 4</option>
                            <option>Minggu 5</option>
                        </select>
                    </label>
                    <label class="grid gap-2 text-sm font-medium">
                        Topik
                        <input name="topic" value="Latihan UTS Metode Numerik" class="rounded-md border border-stone-300 bg-white px-3 py-2 outline-none ring-stone-950/10 focus:ring-4">
                    </label>
                </div>
                <button class="w-fit rounded-md bg-stone-950 px-4 py-2.5 text-sm font-semibold text-white hover:bg-stone-800">Publish Materi</button>
            </form>
        </section>

        @if($published)
            <section class="mt-6 rounded-lg border border-green-200 bg-green-50 p-5">
                <div class="font-semibold text-green-900">Materi sudah dipublish</div>
                <p class="mt-1 text-sm text-green-800">{{ $published['file_name'] }} disimpan ke {{ $published['course'] }} / {{ $published['week'] }} / {{ $published['topic'] }}.</p>
            </section>
        @endif
    </div>
</x-layouts.eduspace>
