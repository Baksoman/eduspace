<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classworks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignUuid('topic_id')->nullable()->constrained('topics')->nullOnDelete();
            $table->foreignUuid('author_id')->constrained('users');

            $table->enum('type', ['assignment', 'quiz_assignment', 'question', 'material']);
            $table->string('title');
            $table->text('description')->nullable();

            // Status & Scheduling
            $table->enum('status', ['draft', 'scheduled', 'published'])->default('published');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('published_at')->nullable();

            // Due date
            $table->date('due_date')->nullable();
            $table->time('due_time')->nullable();

            // Grading
            $table->boolean('is_graded')->default(true);
            $table->decimal('points', 8, 2)->nullable();

            // Assignment-specific: attachment access mode
            $table->enum('attachment_mode', ['view', 'edit', 'copy'])->nullable();

            // Question-specific
            $table->enum('question_type', ['short_answer', 'multiple_choice'])->nullable();
            $table->boolean('allow_classmate_view')->nullable()->default(false);
            $table->boolean('allow_edit_after_submit')->nullable()->default(true);

            // Quiz Assignment (Google Forms)
            $table->string('form_url', 500)->nullable();
            $table->string('form_id')->nullable();

            // Originality Reports
            $table->boolean('originality_report_enabled')->default(false);
            $table->boolean('student_can_self_check_originality')->default(false);

            // Display order
            $table->integer('order_index')->default(0);

            $table->softDeletes();
            $table->timestamps();

            $table->index(['class_id', 'topic_id', 'status']);
        });

        Schema::create('classwork_target_classes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('source_classwork_id')->constrained('classworks')->cascadeOnDelete();
            $table->foreignUuid('class_id')->constrained('classes')->cascadeOnDelete();

            $table->unique(['source_classwork_id', 'class_id']);
        });

        Schema::create('question_options', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('classwork_id')->constrained('classworks')->cascadeOnDelete();
            $table->string('option_text', 1000);
            $table->boolean('is_correct')->default(false);
            $table->integer('order_index')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_options');
        Schema::dropIfExists('classwork_target_classes');
        Schema::dropIfExists('classworks');
    }
};
