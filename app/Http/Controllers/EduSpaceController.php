<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class EduSpaceController extends Controller
{
    public function home(): View|RedirectResponse
    {
        if (session()->has('eduspace_user')) {
            return redirect()->route('dashboard');
        }

        return view('eduspace.login', [
            'accounts' => $this->accounts(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
        ]);

        $validator->after(function ($validator) use ($request): void {
            if (! array_key_exists($request->string('email')->lower()->toString(), $this->accounts())) {
                $validator->errors()->add('email', 'Akun EduSpace tidak ditemukan.');
            }
        });

        $validator->validate();

        $email = $request->string('email')->lower()->toString();
        session()->put('eduspace_user', $this->accounts()[$email]);

        return redirect()->route($email === 'clara@eduspace.id' ? 'lecturer.helicopter' : 'dashboard');
    }

    public function logout(): RedirectResponse
    {
        session()->forget([
            'eduspace_user',
            'submitted_assignments',
            'nudges',
            'upvoted_threads',
            'bulk_reminder_sent',
            'dismissed_ai',
            'grades',
            'published_material',
        ]);

        return redirect()->route('home');
    }

    public function dashboard(): View|RedirectResponse
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->route('home');
        }

        if ($user['role'] === 'lecturer') {
            return redirect()->route('lecturer.helicopter');
        }

        return view('eduspace.student-dashboard', [
            'user' => $user,
            'assignment' => $this->assignments()['rpl-individual'],
            'progress' => $this->isSubmitted('rpl-individual') ? 100 : 60,
            'submitted' => $this->isSubmitted('rpl-individual'),
            'upcoming' => $this->upcoming(),
        ]);
    }

    public function vault(): View|RedirectResponse
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->route('home');
        }

        return view('eduspace.vault', [
            'user' => $user,
            'files' => $this->vaultFiles(),
        ]);
    }

    public function assignment(string $assignment): View|RedirectResponse
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->route('home');
        }

        abort_unless(isset($this->assignments()[$assignment]), 404);

        return view('eduspace.assignment', [
            'user' => $user,
            'assignment' => $this->assignments()[$assignment],
            'submitted' => $this->isSubmitted($assignment),
            'threads' => $this->threads(),
            'upvoted' => session('upvoted_threads', []),
        ]);
    }

    public function submitAssignment(Request $request, string $assignment): RedirectResponse
    {
        abort_unless(isset($this->assignments()[$assignment]), 404);

        $request->validate([
            'file_name' => ['required', 'string', 'max:120'],
        ]);

        $submitted = session('submitted_assignments', []);
        $submitted[$assignment] = [
            'file' => $request->string('file_name')->toString(),
            'submitted_at' => now()->toDateTimeString(),
        ];

        session()->put('submitted_assignments', $submitted);

        return back()->with('status', 'Tugas tersimpan. Undo tersedia 10 detik pada toast.');
    }

    public function undoAssignment(string $assignment): RedirectResponse
    {
        abort_unless(isset($this->assignments()[$assignment]), 404);

        $submitted = session('submitted_assignments', []);
        unset($submitted[$assignment]);
        session()->put('submitted_assignments', $submitted);

        return back()->with('status', 'Submit dibatalkan. Pilih file yang benar sebelum mengirim lagi.');
    }

    public function upvote(string $thread): RedirectResponse
    {
        $threads = $this->threads();
        abort_unless(isset($threads[$thread]), 404);

        $upvoted = session('upvoted_threads', []);
        $upvoted[$thread] = true;
        session()->put('upvoted_threads', $upvoted);

        return back()->with('status', 'Pertanyaan dinaikkan prioritasnya.');
    }

    public function groupHub(string $group): View|RedirectResponse
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->route('home');
        }

        abort_unless($group === 'inventaris', 404);

        return view('eduspace.group-hub', [
            'user' => $user,
            'group' => $this->groupData(),
            'nudges' => session('nudges', []),
            'threads' => $this->threads(),
            'upvoted' => session('upvoted_threads', []),
        ]);
    }

    public function nudge(string $group, string $member): RedirectResponse
    {
        abort_unless($group === 'inventaris', 404);

        $members = Arr::pluck($this->groupData()['members'], 'name', 'id');
        abort_unless(isset($members[$member]), 404);

        $nudges = session('nudges', []);
        $nudges[$member] = min(($nudges[$member] ?? 0) + 1, 3);
        session()->put('nudges', $nudges);

        return back()->with('status', 'Pengingat halus dikirim oleh sistem ke '.$members[$member].'.');
    }

    public function helicopter(): View|RedirectResponse
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->route('home');
        }

        abort_unless($user['role'] === 'lecturer', 403);

        return view('eduspace.lecturer-dashboard', [
            'user' => $user,
            'students' => $this->students(),
            'sent' => session('bulk_reminder_sent', false),
        ]);
    }

    public function bulkReminder(): RedirectResponse
    {
        session()->put('bulk_reminder_sent', true);

        return back()->with('status', 'Pengingat massal dikirim hanya ke 9 mahasiswa yang belum mengumpulkan.');
    }

    public function grading(): View|RedirectResponse
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->route('home');
        }

        abort_unless($user['role'] === 'lecturer', 403);

        return view('eduspace.grading', [
            'user' => $user,
            'dismissed' => session('dismissed_ai', false),
            'grades' => session('grades', []),
        ]);
    }

    public function saveGrade(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student' => ['required', 'string', 'max:80'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'feedback' => ['required', 'string', 'max:500'],
            'dismiss_ai' => ['nullable', 'boolean'],
        ]);

        session()->put('dismissed_ai', (bool) ($data['dismiss_ai'] ?? false));
        session()->put('grades.'.$data['student'], [
            'score' => $data['score'],
            'feedback' => $data['feedback'],
            'released_at' => now()->toDateTimeString(),
        ]);

        return redirect()->route('lecturer.grading')->with('status', 'Nilai Citra disimpan. Mahasiswa berikutnya sudah dimuat.');
    }

    public function materials(): View|RedirectResponse
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect()->route('home');
        }

        abort_unless($user['role'] === 'lecturer', 403);

        return view('eduspace.materials', [
            'user' => $user,
            'published' => session('published_material'),
        ]);
    }

    public function publishMaterial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'file_name' => ['required', 'string', 'max:120'],
            'course' => ['required', 'string', 'max:80'],
            'week' => ['required', 'string', 'max:40'],
            'topic' => ['required', 'string', 'max:80'],
        ]);

        session()->put('published_material', $data + [
            'id' => '9f5b0fc5-9b49-44a5-b1e6-46f28c7f71e2',
            'published_at' => now()->toDateTimeString(),
        ]);

        return back()->with('status', 'Materi dipublish setelah koreksi manual.');
    }

    private function currentUser(): ?array
    {
        return session('eduspace_user');
    }

    private function isSubmitted(string $assignment): bool
    {
        return isset(session('submitted_assignments', [])[$assignment]);
    }

    private function accounts(): array
    {
        return [
            'raka@eduspace.id' => [
                'id' => '8b1ca3fd-f6f6-4cb6-926a-f9122f647a50',
                'name' => 'Raka Pratama',
                'email' => 'raka@eduspace.id',
                'role' => 'student',
            ],
            'dimas@eduspace.id' => [
                'id' => '03d05f70-1eaa-4c4f-9ca6-fc62b065b1bf',
                'name' => 'Dimas Wicaksono',
                'email' => 'dimas@eduspace.id',
                'role' => 'group_leader',
            ],
            'clara@eduspace.id' => [
                'id' => 'f1804f7a-66a6-43b7-9a69-097eb72e720a',
                'name' => 'Bu Clara',
                'email' => 'clara@eduspace.id',
                'role' => 'lecturer',
            ],
        ];
    }

    private function assignments(): array
    {
        return [
            'rpl-individual' => [
                'id' => '53a8d5ed-637b-4216-9a48-8e566188d844',
                'slug' => 'rpl-individual',
                'title' => 'Tugas Rekayasa Perangkat Lunak',
                'course' => 'Rekayasa Perangkat Lunak',
                'deadline' => 'H-1, 23:59',
                'status' => 'Belum dikumpulkan',
                'summary' => 'Buat ringkasan kebutuhan sistem dan diagram UML awal.',
            ],
            'rpl-group' => [
                'id' => 'd587135c-8bb5-489a-92f5-97c1f8a65bda',
                'slug' => 'rpl-group',
                'title' => 'Tugas Besar Proyek Aplikasi',
                'course' => 'Rekayasa Perangkat Lunak',
                'deadline' => '3 hari lagi',
                'status' => 'Dalam progres',
                'summary' => 'Kelompok Aplikasi Inventaris mengumpulkan prototype, laporan, dan source code.',
            ],
        ];
    }

    private function upcoming(): array
    {
        return [
            ['id' => 'f3b71cbf-d8c4-4598-a1df-8f17053ac91d', 'title' => 'UTS Metode Numerik', 'date' => '31 Mei 2026'],
            ['id' => '658bf4e4-4ca1-4302-8ac0-5277b2ca0542', 'title' => 'Kuis RPL', 'date' => '28 Mei 2026'],
        ];
    }

    private function vaultFiles(): array
    {
        return [
            [
                'id' => '7a13a1ac-6fb1-4629-853b-a91f6b8de289',
                'course' => 'Rekayasa Perangkat Lunak',
                'week' => 'Minggu 5',
                'name' => 'RPL_Minggu5_Source.zip',
                'type' => 'zip',
                'children' => ['inventory-app/MainController.java', 'inventory-app/routes/web.php', 'README.txt'],
                'preview' => "class MainController {\n    public function index() {\n        return view('inventory.dashboard');\n    }\n}",
            ],
            [
                'id' => '0fdc9ba3-8c28-4623-b2b8-c6dc377ae090',
                'course' => 'Metode Numerik',
                'week' => 'Minggu 3',
                'name' => 'Tugas_MetNum.zip',
                'type' => 'zip',
                'children' => ['newton-raphson/solver.octave', 'java/NumericSolver.java', 'dataset/input.csv'],
                'preview' => "function root = newton_raphson(f, df, x0)\n  root = x0 - f(x0) / df(x0);\nendfunction",
            ],
        ];
    }

    private function threads(): array
    {
        return [
            'uml-ambiguous' => [
                'id' => '682ba2d0-6d77-47d6-903e-9f087d5b9788',
                'title' => 'Apakah diagram activity wajib dibuat untuk semua role?',
                'author' => 'Nadia Putri',
                'votes' => 18,
                'answer' => 'Cukup role utama: admin gudang, staf pembelian, dan manajer. Jawaban ini sudah dipin.',
            ],
            'format-laporan' => [
                'id' => 'ab0df156-d794-42b7-99a7-d84f56ce9ea9',
                'title' => 'Format laporan final harus mengikuti template minggu 4?',
                'author' => 'Rara Amelia',
                'votes' => 9,
                'answer' => 'Ya, gunakan template minggu 4 dan tambahkan lampiran wireframe.',
            ],
        ];
    }

    private function groupData(): array
    {
        return [
            'id' => '6233e621-9936-4449-a108-4bd050cf1916',
            'name' => 'Aplikasi Inventaris',
            'members' => [
                ['id' => 'dimas', 'name' => 'Dimas Wicaksono', 'done' => 3, 'total' => 3, 'file' => 'frontend-final.zip'],
                ['id' => 'anggota-a', 'name' => 'Rara Amelia', 'done' => 2, 'total' => 3, 'file' => 'laporan-rara.docx'],
                ['id' => 'bayu', 'name' => 'Bayu Setiawan', 'done' => 0, 'total' => 3, 'file' => null],
            ],
            'files' => ['frontend-final.zip', 'laporan-rara.docx', 'database-schema.sql'],
        ];
    }

    private function students(): array
    {
        $names = ['Raka Pratama', 'Dimas Wicaksono', 'Rara Amelia', 'Citra Lestari', 'Nadia Putri', 'Bayu Setiawan', 'Fajar Nugroho', 'Lina Kartika', 'Reno Saputra', 'Salsa Maharani', 'Tomi Hidayat', 'Vina Permata', 'Yusuf Akbar', 'Zahra Aulia', 'Arman Hakim', 'Bima Putra', 'Dewi Laksmi', 'Eka Pradana', 'Gita Safira', 'Hendra Wijaya', 'Intan Sari', 'Joko Santoso', 'Kania Melati', 'Lukman Fitra'];
        $missing = ['Bayu Setiawan', 'Fajar Nugroho', 'Reno Saputra', 'Tomi Hidayat', 'Arman Hakim', 'Bima Putra', 'Hendra Wijaya', 'Joko Santoso', 'Lukman Fitra'];

        return collect($names)->map(fn (string $name, int $index): array => [
            'id' => 'stu-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
            'name' => $name,
            'status' => in_array($name, $missing, true) ? 'Belum' : ($index % 5 === 0 ? 'Telat' : 'Selesai'),
        ])->all();
    }
}
