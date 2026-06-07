<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Material;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $classroom = Classroom::first();
        $teacher = User::where('email', 'like', '%@eduspace%')->first();
        
        if (!$classroom || !$teacher) {
            $this->command->warn('Classroom or teacher not found. Creating sample data...');
            return;
        }

        // Clear existing materials first (for testing)
        Material::where('class_id', $classroom->id)->delete();

        $topics = $classroom->topics;

        // Create some sample materials
        $materials = [
            [
                'title' => 'Silabus Mata Kuliah',
                'file_name' => 'silabus.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 1024 * 500, // 500KB
                'topic_id' => null, // Uncategorized
            ],
            [
                'title' => 'Pengenalan Pemrograman',
                'file_name' => 'intro-programming.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 1024 * 1024 * 2, // 2MB
                'topic_id' => $topics->first()?->id,
            ],
            [
                'title' => 'Contoh Kode JavaScript',
                'file_name' => 'example.js',
                'mime_type' => 'application/javascript',
                'file_size' => 1024 * 10, // 10KB
                'topic_id' => $topics->skip(1)->first()?->id,
            ],
            [
                'title' => 'Slide Presentasi Week 1',
                'file_name' => 'week1-slides.pptx',
                'mime_type' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'file_size' => 1024 * 1024 * 5, // 5MB
                'topic_id' => $topics->first()?->id,
            ],
            [
                'title' => 'Dataset untuk Latihan',
                'file_name' => 'dataset.csv',
                'mime_type' => 'text/csv',
                'file_size' => 1024 * 50, // 50KB
                'topic_id' => $topics->skip(2)->first()?->id,
            ],
        ];

        foreach ($materials as $material) {
            Material::create([
                'class_id' => $classroom->id,
                'topic_id' => $material['topic_id'],
                'uploaded_by' => $teacher->id,
                'title' => $material['title'],
                'file_name' => $material['file_name'],
                'file_path' => 'materials/' . $classroom->id . '/' . $material['file_name'],
                'mime_type' => $material['mime_type'],
                'file_size' => $material['file_size'],
                'storage_disk' => 'public',
            ]);
        }

        $this->command->info('Materials seeded successfully! (' . count($materials) . ' files)');
    }
}
