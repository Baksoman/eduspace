<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. group_members: add nudges_count
        Schema::table('group_members', function (Blueprint $table) {
            $table->integer('nudges_count')->default(0)->after('is_leader');
            $table->integer('weekly_nudges_count')->default(0)->after('nudges_count');
            $table->timestamp('nudge_week_started_at')->nullable()->after('weekly_nudges_count');
            $table->timestamp('escalated_at')->nullable()->after('nudge_week_started_at');
        });

        // 2. attachments: add topic_id (nullable)
        Schema::table('attachments', function (Blueprint $table) {
            $table->foreignUuid('topic_id')->nullable()->after('attachable_id')->constrained()->nullOnDelete();
        });

        // 3. create group_subtasks
        Schema::create('group_subtasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('group_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->boolean('is_completed')->default(false);
            $table->foreignUuid('completed_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('assigned_to_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_subtasks');

        Schema::table('attachments', function (Blueprint $table) {
            $table->dropForeign(['topic_id']);
            $table->dropColumn('topic_id');
        });

        Schema::table('group_members', function (Blueprint $table) {
            $table->dropColumn(['nudges_count', 'weekly_nudges_count', 'nudge_week_started_at', 'escalated_at']);
        });
    }
};
