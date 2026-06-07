<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Database\Eloquent\Relations\Relation::enforceMorphMap([
            'stream_posts' => \App\Models\StreamPost::class,
            'classworks' => \App\Models\Classwork::class,
            'submissions' => \App\Models\Submission::class,
            'classes' => \App\Models\Classroom::class,
        ]);
    }
}
