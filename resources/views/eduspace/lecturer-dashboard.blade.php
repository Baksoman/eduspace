<x-layouts.eduspace :user="$user" active="helicopter" title="Helicopter View">
    <div class="mx-auto max-w-7xl">
        <header class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm text-stone-500">Ruang kendali pengajar</p>
                <h1 class="text-2xl font-semibold">Tugas Rekayasa Perangkat Lunak</h1>
                <p class="mt-2 text-sm text-stone-600">Tingkat pengumpulan 63%. Ada 9 mahasiswa belum mengumpulkan.</p>
            </div>
            <a href="{{ route('lecturer.grading') }}" class="rounded-md bg-stone-950 px-4 py-2.5 text-sm font-semibold text-white hover:bg-stone-800">Mulai Penilaian</a>
        </header>

        <section class="mt-6 rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
            <form method="POST" action="{{ route('lecturer.reminders') }}" class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                @csrf
                <div>
                    <div class="font-semibold">Bulk Action Panel</div>
                    <div class="text-sm text-stone-500">Filter otomatis memilih semua status merah: Belum.</div>
                </div>
                <button class="rounded-md bg-stone-950 px-4 py-2.5 text-sm font-semibold text-white hover:bg-stone-800">{{ $sent ? 'Pengingat Sudah Dikirim' : 'Pilih Semua Belum Kumpul + Kirim Pengingat' }}</button>
            </form>
        </section>

        <section class="mt-6 overflow-hidden rounded-lg border border-stone-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-stone-100 text-xs uppercase text-stone-500">
                        <tr>
                            <th class="px-4 py-3">Mahasiswa</th>
                            <th class="px-4 py-3">UML Diagram</th>
                            <th class="px-4 py-3">Laporan</th>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($students as $student)
                            @php($color = $student['status'] === 'Selesai' ? 'bg-green-100 text-green-800' : ($student['status'] === 'Telat' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'))
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $student['name'] }}</td>
                                <td class="px-4 py-3"><span class="rounded-md px-2 py-1 text-xs font-semibold {{ $color }}">{{ $student['status'] }}</span></td>
                                <td class="px-4 py-3"><span class="rounded-md px-2 py-1 text-xs font-semibold {{ $student['status'] === 'Belum' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">{{ $student['status'] === 'Belum' ? 'Belum' : 'Selesai' }}</span></td>
                                <td class="px-4 py-3"><span class="rounded-md px-2 py-1 text-xs font-semibold {{ $color }}">{{ $student['status'] }}</span></td>
                                <td class="px-4 py-3 text-stone-500">{{ $student['status'] === 'Belum' && $sent ? 'Reminder terkirim' : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.eduspace>
