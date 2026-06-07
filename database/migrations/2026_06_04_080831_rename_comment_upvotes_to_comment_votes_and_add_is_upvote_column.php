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
        Schema::rename('comment_upvotes', 'comment_votes');
        
        Schema::table('comment_votes', function (Blueprint $table) {
            $table->boolean('is_upvote')->default(true)->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comment_votes', function (Blueprint $table) {
            $table->dropColumn('is_upvote');
        });

        Schema::rename('comment_votes', 'comment_upvotes');
    }
};
