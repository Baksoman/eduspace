<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('classwork_id')->constrained('classworks')->cascadeOnDelete();
            $table->foreignUuid('student_id')->constrained('users');

            $table->enum('status', ['assigned', 'turned_in', 'returned', 'missing'])
                  ->default('assigned');
            $table->boolean('is_late')->default(false);

            $table->timestamp('turned_in_at')->nullable();
            $table->timestamp('unsubmitted_at')->nullable();
            $table->timestamp('returned_at')->nullable();

            $table->timestamps();

            $table->unique(['classwork_id', 'student_id']);
            $table->index(['student_id', 'status']);
        });

        Schema::create('submission_answers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('submission_id')->constrained('submissions')->cascadeOnDelete();
            $table->foreignUuid('question_option_id')->nullable()
                  ->constrained('question_options')->nullOnDelete();
            $table->text('answer_text')->nullable();
            $table->timestamps();
        });

        Schema::create('grades', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('submission_id')->unique()->constrained('submissions')->cascadeOnDelete();
            $table->foreignUuid('grader_id')->constrained('users');
            $table->decimal('points', 8, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->timestamps();
        });

        Schema::create('rubric_grades', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('grade_id')->constrained('grades')->cascadeOnDelete();
            $table->foreignUuid('criteria_id')->constrained('rubric_criteria');
            $table->foreignUuid('level_id')->nullable()->constrained('rubric_levels')->nullOnDelete();
            $table->decimal('points', 8, 2)->default(0);

            $table->unique(['grade_id', 'criteria_id']);
        });

        Schema::create('originality_reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('submission_id')->constrained('submissions')->cascadeOnDelete();

            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])
                  ->default('pending');
            $table->decimal('similarity_percentage', 5, 2)->nullable();
            $table->json('web_matches')->nullable();
            $table->json('peer_matches')->nullable();
            $table->string('report_url', 500)->nullable();
            $table->timestamp('checked_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('originality_reports');
        Schema::dropIfExists('rubric_grades');
        Schema::dropIfExists('grades');
        Schema::dropIfExists('submission_answers');
        Schema::dropIfExists('submissions');
    }
};
