<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stream_posts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignUuid('author_id')->constrained('users');
            $table->text('content');

            $table->enum('status', ['draft', 'scheduled', 'published'])->default('published');
            $table->boolean('is_pinned')->default(false);
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->index(['class_id', 'status', 'is_pinned']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stream_posts');
    }
};
