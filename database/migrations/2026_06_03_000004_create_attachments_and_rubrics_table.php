<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Polymorphic attachments for stream_posts, classworks, submissions
        Schema::create('attachments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('attachable_type', 50);
            $table->uuid('attachable_id');

            $table->enum('type', ['drive', 'link', 'file', 'youtube']);
            $table->string('title')->nullable();
            $table->string('url', 1000);

            // Google Drive metadata
            $table->string('drive_file_id')->nullable();
            $table->string('mime_type', 100)->nullable();

            // File upload metadata
            $table->bigInteger('file_size')->unsigned()->nullable();
            $table->string('storage_path', 500)->nullable();

            $table->string('thumbnail_url', 500)->nullable();
            $table->integer('order_index')->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['attachable_type', 'attachable_id']);
        });

        Schema::create('rubrics', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('classwork_id')->unique()->constrained('classworks')->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->timestamps();
        });

        Schema::create('rubric_criteria', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('rubric_id')->constrained('rubrics')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('max_points', 8, 2)->default(0);
            $table->integer('order_index')->default(0);
        });

        Schema::create('rubric_levels', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('criteria_id')->constrained('rubric_criteria')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('points', 8, 2)->default(0);
            $table->integer('order_index')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rubric_levels');
        Schema::dropIfExists('rubric_criteria');
        Schema::dropIfExists('rubrics');
        Schema::dropIfExists('attachments');
    }
};
