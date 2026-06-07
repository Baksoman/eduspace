<?php

namespace Database\Seeders;

use App\Enums\ClassMemberRole;
use App\Enums\ClassworkType;
use App\Enums\PostStatus;
use App\Enums\SubmissionStatus;
use App\Enums\OriginalityStatus;
use App\Models\Attachment;
use App\Models\ClassMember;
use App\Models\Classroom;
use App\Models\Classwork;
use App\Models\Comment;
use App\Models\OriginalityReport;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\GroupSubtask;
use App\Models\Submission;
use App\Models\Topic;
use App\Models\User;
use App\Support\ClassCodeGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Set reference date: 7 Juni 2026
        $today = Carbon::create(2026, 6, 7, 12, 0, 0);
        
        // 1. USERS
        $clara = User::create(['name' => 'Bu Clara', 'email' => 'clara@eduspace.id', 'password' => Hash::make('password'), 'email_verified_at' => $today]);
        $budi = User::create(['name' => 'Pak Budi', 'email' => 'budi@eduspace.id', 'password' => Hash::make('password'), 'email_verified_at' => $today]);
        
        $raka = User::create(['name' => 'Raka', 'email' => 'raka@eduspace.id', 'password' => Hash::make('password'), 'email_verified_at' => $today]);
        $rara = User::create(['name' => 'Rara', 'email' => 'rara@eduspace.id', 'password' => Hash::make('password'), 'email_verified_at' => $today]);
        $dimas = User::create(['name' => 'Dimas Prasetyo', 'email' => 'dimas@eduspace.id', 'password' => Hash::make('password'), 'email_verified_at' => $today]);
        $bayu = User::create(['name' => 'Bayu Setiawan', 'email' => 'bayu@eduspace.id', 'password' => Hash::make('password'), 'email_verified_at' => $today]);
        $citra = User::create(['name' => 'Citra Lestari', 'email' => 'citra@eduspace.id', 'password' => Hash::make('password'), 'email_verified_at' => $today]);

        $otherStudents = collect();
        for ($i = 1; $i <= 19; $i++) {
            $otherStudents->push(User::create([
                'name' => "Mahasiswa RPL $i",
                'email' => "mhs$i@eduspace.id",
                'password' => Hash::make('password'),
                'email_verified_at' => $today,
            ]));
        }

        // 2. CLASSES
        $rplClass = Classroom::create([
            'owner_id' => $clara->id,
            'name' => 'Rekayasa Perangkat Lunak',
            'section' => 'A',
            'subject' => 'Ilmu Komputer',
            'room' => 'Lab Komputer 1',
            'class_code' => ClassCodeGenerator::generate(),
            'header_theme' => 'blueberry',
            'stream_permission' => 'all',
        ]);

        $mathClass = Classroom::create([
            'owner_id' => $clara->id,
            'name' => 'Kalkulus Lanjut',
            'section' => 'B',
            'subject' => 'Matematika',
            'room' => 'R-102',
            'class_code' => ClassCodeGenerator::generate(),
            'header_theme' => 'spearmint',
            'stream_permission' => 'all',
        ]);

        $webClass = Classroom::create([
            'owner_id' => $budi->id,
            'name' => 'Pemrograman Web',
            'section' => 'A',
            'subject' => 'Ilmu Komputer',
            'room' => 'Lab Komputer 2',
            'class_code' => ClassCodeGenerator::generate(),
            'header_theme' => 'tangerine',
            'stream_permission' => 'all',
        ]);

        $dbClass = Classroom::create([
            'owner_id' => $budi->id,
            'name' => 'Basis Data',
            'section' => 'B',
            'subject' => 'Ilmu Komputer',
            'room' => 'R-201',
            'class_code' => ClassCodeGenerator::generate(),
            'header_theme' => 'flamingo',
            'stream_permission' => 'all',
        ]);

        // 3. CLASS MEMBERS
        ClassMember::create(['class_id' => $rplClass->id, 'user_id' => $clara->id, 'role' => ClassMemberRole::Teacher]);
        ClassMember::create(['class_id' => $mathClass->id, 'user_id' => $clara->id, 'role' => ClassMemberRole::Teacher]);
        ClassMember::create(['class_id' => $webClass->id, 'user_id' => $budi->id, 'role' => ClassMemberRole::Teacher]);
        ClassMember::create(['class_id' => $dbClass->id, 'user_id' => $budi->id, 'role' => ClassMemberRole::Teacher]);

        $allRplStudents = collect([$raka, $rara, $dimas, $bayu, $citra])->merge($otherStudents);
        
        foreach ($allRplStudents as $student) {
            ClassMember::create(['class_id' => $rplClass->id, 'user_id' => $student->id, 'role' => ClassMemberRole::Student]);
        }
        
        // Students in other classes
        ClassMember::create(['class_id' => $mathClass->id, 'user_id' => $raka->id, 'role' => ClassMemberRole::Student]);
        ClassMember::create(['class_id' => $webClass->id, 'user_id' => $raka->id, 'role' => ClassMemberRole::Student]);
        ClassMember::create(['class_id' => $webClass->id, 'user_id' => $rara->id, 'role' => ClassMemberRole::Student]);
        ClassMember::create(['class_id' => $webClass->id, 'user_id' => $dimas->id, 'role' => ClassMemberRole::Student]);
        ClassMember::create(['class_id' => $dbClass->id, 'user_id' => $bayu->id, 'role' => ClassMemberRole::Student]);
        ClassMember::create(['class_id' => $dbClass->id, 'user_id' => $citra->id, 'role' => ClassMemberRole::Student]);

        // 4. TOPICS
        $topicRplM5 = Topic::create(['class_id' => $rplClass->id, 'name' => 'Minggu ke-5: Design Pattern', 'order_index' => 0]);
        $topicRplUML = Topic::create(['class_id' => $rplClass->id, 'name' => 'Minggu ke-6: UML', 'order_index' => 1]);
        $topicRplTest = Topic::create(['class_id' => $rplClass->id, 'name' => 'Minggu ke-7: Testing', 'order_index' => 2]);
        $topicMath = Topic::create(['class_id' => $mathClass->id, 'name' => 'Integral', 'order_index' => 0]);
        $topicWeb = Topic::create(['class_id' => $webClass->id, 'name' => 'Laravel Framework', 'order_index' => 0]);
        $topicDb = Topic::create(['class_id' => $dbClass->id, 'name' => 'Normalisasi Database', 'order_index' => 0]);

        // 5. CLASSWORKS
        
        // URGENT: Due today (7 Juni 2026)
        $mathUrgentTask = Classwork::create([
            'class_id' => $mathClass->id,
            'topic_id' => $topicMath->id,
            'author_id' => $clara->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Tugas Individu: Integral Parsial',
            'description' => 'Kerjakan soal 1-5 tentang teknik integral parsial.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->subDays(2),
            'due_date' => $today->copy(),
            'due_time' => '23:59',
            'is_graded' => true,
            'points' => 100,
        ]);
        Submission::create([
            'classwork_id' => $mathUrgentTask->id,
            'student_id' => $raka->id,
            'status' => SubmissionStatus::Assigned,
        ]);

        // Due 7 Juni malam (sama dengan hari ini tapi label berbeda)
        $eveningTask = Classwork::create([
            'class_id' => $rplClass->id,
            'topic_id' => $topicRplM5->id,
            'author_id' => $clara->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Latihan: Factory Pattern',
            'description' => 'Implementasikan Factory Pattern untuk sistem notifikasi.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->subDays(3),
            'due_date' => $today->copy(),
            'due_time' => '21:00',
            'is_graded' => true,
            'points' => 40,
        ]);
        Submission::create([
            'classwork_id' => $eveningTask->id,
            'student_id' => $raka->id,
            'status' => SubmissionStatus::Assigned,
        ]);

        // Due 8 Juni 2026
        $task8Juni = Classwork::create([
            'class_id' => $webClass->id,
            'topic_id' => $topicWeb->id,
            'author_id' => $budi->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Tugas: Middleware Laravel',
            'description' => 'Buat custom middleware untuk authentication.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->subDays(2),
            'due_date' => $today->copy()->addDay(),
            'due_time' => '14:00',
            'is_graded' => true,
            'points' => 50,
        ]);
        Submission::create([
            'classwork_id' => $task8Juni->id,
            'student_id' => $raka->id,
            'status' => SubmissionStatus::Assigned,
        ]);

        // Due 9 Juni 2026
        $task9Juni = Classwork::create([
            'class_id' => $rplClass->id,
            'topic_id' => $topicRplUML->id,
            'author_id' => $clara->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Quiz: Sequence Diagram',
            'description' => 'Buat sequence diagram untuk use case login.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->subDay(),
            'due_date' => $today->copy()->addDays(2),
            'due_time' => '16:00',
            'is_graded' => true,
            'points' => 35,
        ]);
        Submission::create([
            'classwork_id' => $task9Juni->id,
            'student_id' => $raka->id,
            'status' => SubmissionStatus::Assigned,
        ]);

        // Material with attachment
        $rplMaterialWeek5 = Classwork::create([
            'class_id' => $rplClass->id,
            'topic_id' => $topicRplM5->id,
            'author_id' => $clara->id,
            'type' => ClassworkType::Material,
            'title' => 'Materi Rekayasa Perangkat Lunak minggu ke-5',
            'description' => 'Silahkan pelajari materi Design Pattern berikut.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->subDays(5),
        ]);
        Attachment::create([
            'attachable_type' => 'classworks',
            'attachable_id' => $rplMaterialWeek5->id,
            'type' => 'file',
            'title' => 'rpl_minggu_5_source_code.zip',
            'url' => 'https://example.com/rpl_minggu_5_source_code.zip',
        ]);

        // Group project with subtasks
        $rplGroupProject = Classwork::create([
            'class_id' => $rplClass->id,
            'topic_id' => $topicRplM5->id,
            'author_id' => $clara->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Tugas Besar: Aplikasi Inventaris',
            'description' => 'Kerjakan proyek dalam kelompok. Buat aplikasi inventaris dengan fitur CRUD lengkap.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->subDays(4),
            'due_date' => $today->copy()->addDays(7),
            'is_graded' => true,
            'points' => 100,
        ]);
        
        $groupAplikasi = Group::create([
            'classwork_id' => $rplGroupProject->id,
            'name' => 'Kelompok 1 - Aplikasi Inventaris',
            'description' => 'Fokus pada backend dan frontend.',
        ]);
        
        GroupMember::create(['group_id' => $groupAplikasi->id, 'user_id' => $dimas->id, 'is_leader' => true]);
        GroupMember::create(['group_id' => $groupAplikasi->id, 'user_id' => $bayu->id, 'is_leader' => false]);
        GroupMember::create(['group_id' => $groupAplikasi->id, 'user_id' => $raka->id, 'is_leader' => false]);
        
        GroupSubtask::create(['group_id' => $groupAplikasi->id, 'title' => 'Buat ERD', 'is_completed' => false, 'assigned_to_id' => $bayu->id]);
        GroupSubtask::create(['group_id' => $groupAplikasi->id, 'title' => 'Desain API', 'is_completed' => false, 'assigned_to_id' => $bayu->id]);
        GroupSubtask::create(['group_id' => $groupAplikasi->id, 'title' => 'Setup Database', 'is_completed' => false, 'assigned_to_id' => $bayu->id]);

        // Comment/Question
        Comment::create([
            'commentable_type' => 'classworks',
            'commentable_id' => $rplGroupProject->id,
            'author_id' => $citra->id,
            'content' => 'Bu Clara, untuk tugas kelompok Aplikasi Inventaris ini apakah harus menggunakan framework tertentu?',
            'created_at' => $today->copy()->subDay(),
        ]);

        // For Task 5 & 6 (Clara): "UML Diagram" task, 63% submitted, 9 missing. Citra submitted and got AI warning 72%.
        $umlTask = Classwork::create([
            'class_id' => $rplClass->id,
            'topic_id' => $topicRplUML->id,
            'author_id' => $clara->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Tugas: UML Diagram',
            'description' => 'Buat UML Diagram untuk Use Case dan Activity.',
            'status' => PostStatus::Published,
            'published_at' => now()->subDays(3),
            'due_date' => now()->subDay(), // Past due
            'is_graded' => true,
            'points' => 100,
            'originality_report_enabled' => true,
        ]);

        // Total students = 24. 15 submitted, 9 missing.
        // Citra submitted
        $citraSub = Submission::create([
            'classwork_id' => $umlTask->id,
            'student_id' => $citra->id,
            'status' => SubmissionStatus::TurnedIn,
            'turned_in_at' => now()->subDays(1),
        ]);
        OriginalityReport::create([
            'submission_id' => $citraSub->id,
            'status' => OriginalityStatus::Completed,
            'similarity_percentage' => 72.00,
            'web_matches' => json_encode(['template standar UML' => 'http://example.com/uml-template']),
        ]);

        // Other students: 14 more submitted (making 15 total), 9 missing
        $countTurnedIn = 1;
        foreach ($allRplStudents as $student) {
            if ($student->id === $citra->id) continue;
            
            if ($countTurnedIn < 15) {
                Submission::create([
                    'classwork_id' => $umlTask->id,
                    'student_id' => $student->id,
                    'status' => SubmissionStatus::TurnedIn,
                    'turned_in_at' => now()->subDays(1),
                ]);
                $countTurnedIn++;
            } else {
                Submission::create([
                    'classwork_id' => $umlTask->id,
                    'student_id' => $student->id,
                    'status' => SubmissionStatus::Assigned, // meaning missing since due date is past
                ]);
            }
        }

        // Past due task with originality check (Clara: check submissions & AI plagiarism)
        $umlTask = Classwork::create([
            'class_id' => $rplClass->id,
            'topic_id' => $topicRplUML->id,
            'author_id' => $clara->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Tugas: UML Diagram',
            'description' => 'Buat UML Diagram untuk Use Case dan Activity Diagram sistem perpustakaan.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->subDays(5),
            'due_date' => $today->copy()->subDay(),
            'is_graded' => true,
            'points' => 100,
            'originality_report_enabled' => true,
        ]);

        // 15 submitted (63%), 9 missing
        $citraSub = Submission::create([
            'classwork_id' => $umlTask->id,
            'student_id' => $citra->id,
            'status' => SubmissionStatus::TurnedIn,
            'turned_in_at' => $today->copy()->subDays(2),
        ]);
        OriginalityReport::create([
            'submission_id' => $citraSub->id,
            'status' => OriginalityStatus::Completed,
            'similarity_percentage' => 72.00,
            'web_matches' => json_encode(['template standar UML' => 'http://example.com/uml-template']),
        ]);

        $countTurnedIn = 1;
        foreach ($allRplStudents as $student) {
            if ($student->id === $citra->id) continue;
            
            if ($countTurnedIn < 15) {
                Submission::create([
                    'classwork_id' => $umlTask->id,
                    'student_id' => $student->id,
                    'status' => SubmissionStatus::TurnedIn,
                    'turned_in_at' => $today->copy()->subDays(rand(2, 3)),
                ]);
                $countTurnedIn++;
            } else {
                Submission::create([
                    'classwork_id' => $umlTask->id,
                    'student_id' => $student->id,
                    'status' => SubmissionStatus::Assigned,
                ]);
            }
        }

        // Upcoming quiz (10 Juni)
        Classwork::create([
            'class_id' => $rplClass->id,
            'topic_id' => $topicRplTest->id,
            'author_id' => $clara->id,
            'type' => ClassworkType::QuizAssignment,
            'title' => 'Quiz: Unit Testing',
            'description' => 'Quiz tentang konsep dan implementasi unit testing.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy(),
            'due_date' => $today->copy()->addDays(3),
            'due_time' => '14:00',
            'is_graded' => true,
            'points' => 50,
        ]);

        // Web class - upcoming deadline (12 Juni)
        Classwork::create([
            'class_id' => $webClass->id,
            'topic_id' => $topicWeb->id,
            'author_id' => $budi->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Tugas: Laravel CRUD',
            'description' => 'Buat aplikasi CRUD sederhana menggunakan Laravel.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->subDays(3),
            'due_date' => $today->copy()->addDays(5),
            'is_graded' => true,
            'points' => 100,
        ]);

        // DB class - material only
        Classwork::create([
            'class_id' => $dbClass->id,
            'topic_id' => $topicDb->id,
            'author_id' => $budi->id,
            'type' => ClassworkType::Material,
            'title' => 'Materi: Normalisasi Database 3NF',
            'description' => 'Pelajari konsep normalisasi hingga 3NF.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->subDay(),
        ]);

        // Past due without submissions
        Classwork::create([
            'class_id' => $rplClass->id,
            'topic_id' => $topicRplM5->id,
            'author_id' => $clara->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Tugas: Analisis Design Pattern',
            'description' => 'Analisis 3 design pattern yang sering digunakan.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->subDays(7),
            'due_date' => $today->copy()->subDays(2),
            'is_graded' => true,
            'points' => 75,
        ]);

        // COMPLETED TASKS THIS WEEK (for progress calculation)
        // Minggu ini: 7-13 Juni 2026
        
        // Task 1: Completed - due 5 Juni (awal minggu), dikumpul 4 Juni
        $completedTask1 = Classwork::create([
            'class_id' => $rplClass->id,
            'topic_id' => $topicRplM5->id,
            'author_id' => $clara->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Latihan: Singleton Pattern',
            'description' => 'Implementasikan Singleton Pattern dalam Java.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->startOfWeek()->subDays(2),
            'due_date' => $today->copy()->startOfWeek()->addDay(), // 5 Juni (Kamis awal minggu)
            'due_time' => '23:59',
            'is_graded' => true,
            'points' => 50,
        ]);
        
        // Raka completed (SUDAH KUMPUL)
        Submission::create([
            'classwork_id' => $completedTask1->id,
            'student_id' => $raka->id,
            'status' => SubmissionStatus::TurnedIn,
            'turned_in_at' => $today->copy()->startOfWeek(), // 4 Juni
        ]);

        // Task 2: Completed - due 6 Juni, dikumpul 6 Juni
        $completedTask2 = Classwork::create([
            'class_id' => $webClass->id,
            'topic_id' => $topicWeb->id,
            'author_id' => $budi->id,
            'type' => ClassworkType::QuizAssignment,
            'title' => 'Quiz: Routing Laravel',
            'description' => 'Quiz tentang routing di Laravel.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->startOfWeek()->subDay(),
            'due_date' => $today->copy()->startOfWeek()->addDays(2), // 6 Juni (Jumat)
            'due_time' => '15:00',
            'is_graded' => true,
            'points' => 30,
        ]);
        
        // Raka completed (SUDAH KUMPUL)
        Submission::create([
            'classwork_id' => $completedTask2->id,
            'student_id' => $raka->id,
            'status' => SubmissionStatus::TurnedIn,
            'turned_in_at' => $today->copy()->startOfWeek()->addDays(2), // 6 Juni
        ]);

        // Task 3: Due 10 Juni (masih minggu ini), BELUM KUMPUL
        $pendingTask = Classwork::create([
            'class_id' => $rplClass->id,
            'topic_id' => $topicRplTest->id,
            'author_id' => $clara->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Tugas: Membuat Unit Test',
            'description' => 'Buat unit test untuk kelas Calculator dengan JUnit.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->startOfWeek(),
            'due_date' => $today->copy()->addDays(3), // 10 Juni (Selasa)
            'due_time' => '23:59',
            'is_graded' => true,
            'points' => 60,
        ]);
        
        // Belum dikumpul
        Submission::create([
            'classwork_id' => $pendingTask->id,
            'student_id' => $raka->id,
            'status' => SubmissionStatus::Assigned,
        ]);

        // Task 4: Due 11 Juni (masih minggu ini), BELUM KUMPUL
        $pendingTask2 = Classwork::create([
            'class_id' => $dbClass->id,
            'topic_id' => $topicDb->id,
            'author_id' => $budi->id,
            'type' => ClassworkType::Assignment,
            'title' => 'Tugas: Normalisasi Database',
            'description' => 'Normalisasi tabel database hingga 3NF.',
            'status' => PostStatus::Published,
            'published_at' => $today->copy()->subDay(),
            'due_date' => $today->copy()->addDays(4), // 11 Juni (Rabu)
            'due_time' => '18:00',
            'is_graded' => true,
            'points' => 70,
        ]);
        
        // Bayu enrolled di DB class, belum kumpul
        Submission::create([
            'classwork_id' => $pendingTask2->id,
            'student_id' => $bayu->id,
            'status' => SubmissionStatus::Assigned,
        ]);

        // Progress minggu ini untuk Raka: 2 completed / 3 total (task 1,2 kumpul, task 3 belum) = 67%
        // Catatan: task 4 bukan untuk Raka (dia tidak di kelas DB)

        // Call MaterialSeeder
        $this->call(MaterialSeeder::class);
    }
}

