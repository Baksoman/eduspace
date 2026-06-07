<?php

namespace App\Providers;

use App\Models\Classroom;
use App\Models\Classwork;
use App\Models\Comment;
use App\Models\StreamPost;
use App\Models\Submission;
use App\Policies\ClassroomPolicy;
use App\Policies\ClassworkPolicy;
use App\Policies\CommentPolicy;
use App\Policies\StreamPostPolicy;
use App\Policies\SubmissionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Classroom::class => ClassroomPolicy::class,
        Classwork::class => ClassworkPolicy::class,
        Comment::class => CommentPolicy::class,
        StreamPost::class => StreamPostPolicy::class,
        Submission::class => SubmissionPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
