<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('owner_id')->constrained('users');

            $table->string('name');
            $table->string('section')->nullable();
            $table->string('subject')->nullable();
            $table->string('room')->nullable();

            // Class code for joining
            $table->string('class_code', 10)->unique();
            $table->boolean('class_code_enabled')->default(true);

            // Class header appearance
            $table->string('header_image_url', 500)->nullable();
            $table->string('header_theme', 100)->nullable();

            // Stream posting policy
            $table->enum('stream_permission', ['all', 'students_comment_only', 'teacher_only'])
                  ->default('all');

            // Google integrations metadata
            $table->string('meet_link', 500)->nullable();
            $table->string('google_drive_folder_id')->nullable();
            $table->string('google_calendar_id')->nullable();

            $table->timestamp('archived_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('class_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();

            $table->enum('role', ['teacher', 'co_teacher', 'student']);
            $table->boolean('is_muted')->default(false);
            $table->timestamp('joined_at')->useCurrent();

            $table->unique(['class_id', 'user_id']);
        });

        Schema::create('topics', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('class_id')->constrained('classes')->cascadeOnDelete();
            $table->string('name');
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topics');
        Schema::dropIfExists('class_members');
        Schema::dropIfExists('classes');
    }
};
