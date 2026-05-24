<x-layouts.eduspace :user="$user" active="grading" title="One-Screen Grading">
    <div class="mx-auto max-w-7xl">
        <header>
            <p class="text-sm text-stone-500">One-Screen Grading</p>
            <h1 class="text-2xl font-semibold">UML Diagram - Citra Lestari</h1>
            <p class="mt-2 text-sm text-stone-600">Panel kiri untuk preview tugas, panel kanan untuk rubric dan feedback.</p>
        </header>

        <section class="mt-6 grid min-h-[640px] gap-5 xl:grid-cols-[1.1fr_.9fr]">
            <article class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4 border-b border-stone-200 pb-4">
                    <div>
                        <h2 class="font-semibold">Preview Dokumen</h2>
                        <p class="text-sm text-stone-500">citra-lestari-uml.pdf</p>
                    </div>
                    <span class="rounded-md bg-stone-100 px-3 py-1 text-xs font-medium">Loaded instantly</span>
                </div>
                <div class="mt-5 grid gap-4">
                    <div class="rounded-lg border border-stone-200 bg-stone-50 p-5">
                        <h3 class="font-semibold">Use Case Diagram</h3>
                        <div class="mt-4 grid gap-3 sm:grid-cols-3">
                            <div class="rounded-md border border-stone-300 bg-white p-4 text-center text-sm">Admin Gudang</div>
                            <div class="rounded-md border border-stone-300 bg-white p-4 text-center text-sm">Kelola Barang</div>
                            <div class="rounded-md border border-stone-300 bg-white p-4 text-center text-sm">Manajer</div>
                        </div>
                    </div>
                    <div class="rounded-lg border border-stone-200 bg-stone-50 p-5">
                        <h3 class="font-semibold">Catatan Submission</h3>
                        <p class="mt-2 text-sm leading-6 text-stone-600">Template UML standar digunakan untuk menjaga konsistensi. Relasi aktor dan sistem sudah disesuaikan dengan studi kasus inventaris.</p>
                    </div>
                </div>
            </article>

            <aside class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                <div class="border-b border-stone-200 pb-4">
                    <h2 class="font-semibold">Rubric Panel</h2>
                    <p class="text-sm text-stone-500">Nilai dan feedback tetap diputuskan manual oleh dosen.</p>
                </div>

                @unless($dismissed)
                    <div class="mt-5 rounded-lg border border-yellow-200 bg-yellow-50 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold text-yellow-900">AI Suggestion: Kemiripan 72%</div>
                                <p class="mt-1 text-sm text-yellow-800">Kemiripan terdeteksi karena template standar UML. Ini saran non-blocking, bukan vonis.</p>
                            </div>
                            <button type="button" data-dismiss-ai class="rounded-md border border-yellow-300 bg-white px-3 py-1.5 text-xs font-semibold text-yellow-900">Dismiss</button>
                        </div>
                    </div>
                @endunless

                <form method="POST" action="{{ route('lecturer.grading.save') }}" class="mt-5 grid gap-4">
                    @csrf
                    <input type="hidden" name="student" value="Citra Lestari">
                    <input type="hidden" name="dismiss_ai" value="{{ $dismissed ? 1 : 0 }}" data-dismiss-ai-input>

                    <label class="grid gap-2 text-sm font-medium">
                        Nilai
                        <input name="score" type="number" min="0" max="100" value="{{ $grades['Citra Lestari']['score'] ?? 85 }}" class="rounded-md border border-stone-300 px-3 py-2 outline-none ring-stone-950/10 focus:ring-4">
                    </label>

                    <label class="grid gap-2 text-sm font-medium">
                        Feedback
                        <textarea name="feedback" rows="5" class="rounded-md border border-stone-300 px-3 py-2 outline-none ring-stone-950/10 focus:ring-4">{{ $grades['Citra Lestari']['feedback'] ?? 'Bagus' }}</textarea>
                    </label>

                    <button class="rounded-md bg-stone-950 px-4 py-2.5 text-sm font-semibold text-white hover:bg-stone-800">Submit & Next Student</button>
                </form>

                @if(isset($grades['Citra Lestari']))
                    <div class="mt-5 rounded-md bg-green-50 p-3 text-sm text-green-800">
                        Nilai 85 tersimpan. Preview mahasiswa berikutnya sudah siap.
                    </div>
                    <div class="mt-4 rounded-lg border border-stone-200 bg-stone-50 p-4">
                        <div class="text-xs uppercase text-stone-500">Next Student</div>
                        <div class="mt-1 font-semibold">Nadia Putri</div>
                        <div class="text-sm text-stone-500">nadia-putri-uml.pdf</div>
                    </div>
                @endif
            </aside>
        </section>
    </div>
</x-layouts.eduspace>
