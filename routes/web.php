<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ClassMemberController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\ClassworkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GradingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StreamPostController;
use App\Http\Controllers\TopicController;
use Illuminate\Support\Facades\Route;

// ─── Guest Routes ────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::get('/register', fn() => redirect()->route('login'))->name('register');
    Route::post('/auth/validate', [AuthController::class, 'validateField'])->name('auth.validate');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.process');

    // Google OAuth
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
});

// ─── Authenticated Routes ────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard-modes', [DashboardController::class, 'modes'])->name('dashboard.modes');
    Route::post('/dashboard-modes/remind', [DashboardController::class, 'remindStudents'])->name('dashboard.remind');

    // All Materials
    Route::get('/materials', [\App\Http\Controllers\MaterialController::class, 'indexAll'])->name('materials.all');
    Route::get('/materials/class/{classroom}', [\App\Http\Controllers\MaterialController::class, 'classroomMaterials'])->name('materials.classroom');

    // Create & Join class
    Route::get('/classes/create', [ClassroomController::class, 'create'])->name('classroom.create');
    Route::post('/classes', [ClassroomController::class, 'store'])->name('classroom.store');
    Route::get('/classes/join', [ClassroomController::class, 'joinForm'])->name('classroom.join');
    Route::post('/classes/join', [ClassroomController::class, 'join'])->name('classroom.join.process');

    // Classroom routes (with class member check)
    Route::prefix('/classes/{classroom}')->name('classroom.')->group(function () {
        // Tabs
        Route::get('/', [ClassroomController::class, 'show'])->name('show');
        Route::get('/classwork', [ClassroomController::class, 'classwork'])->name('classwork');
        Route::get('/materi', [\App\Http\Controllers\MaterialController::class, 'index'])->name('materi');
        Route::get('/materi/data', [\App\Http\Controllers\MaterialController::class, 'getMaterials'])->name('materi.data');
        Route::get('/materi/folders', [\App\Http\Controllers\MaterialController::class, 'getFolders'])->name('materi.folders');
        Route::post('/materi/upload', [\App\Http\Controllers\MaterialController::class, 'upload'])->name('materi.upload');
        Route::delete('/materi/{material}', [\App\Http\Controllers\MaterialController::class, 'destroy'])->name('materi.destroy');
        Route::get('/people', [ClassroomController::class, 'people'])->name('people');
        Route::get('/settings', [ClassroomController::class, 'settings'])->name('settings');

        // Class management
        Route::put('/', [ClassroomController::class, 'update'])->name('update');
        Route::delete('/', [ClassroomController::class, 'destroy'])->name('destroy');
        Route::post('/archive', [ClassroomController::class, 'archive'])->name('archive');
        Route::post('/unarchive', [ClassroomController::class, 'unarchive'])->name('unarchive');
        Route::post('/copy', [ClassroomController::class, 'copy'])->name('copy');
        Route::post('/regenerate-code', [ClassroomController::class, 'regenerateCode'])->name('regenerateCode');
        Route::post('/toggle-code', [ClassroomController::class, 'toggleCode'])->name('toggleCode');

        // Stream posts
        Route::post('/posts', [StreamPostController::class, 'store'])->name('posts.store');
        Route::put('/posts/{post}', [StreamPostController::class, 'update'])->name('posts.update');
        Route::delete('/posts/{post}', [StreamPostController::class, 'destroy'])->name('posts.destroy');
        Route::post('/posts/{post}/pin', [StreamPostController::class, 'togglePin'])->name('posts.pin');

        // Topics (for materi organization)
        Route::post('/topics', [TopicController::class, 'store'])->name('topics.store');
        Route::put('/topics/{topic}', [TopicController::class, 'update'])->name('topics.update');
        Route::delete('/topics/{topic}', [TopicController::class, 'destroy'])->name('topics.destroy');
        Route::post('/topics/reorder', [TopicController::class, 'reorder'])->name('topics.reorder');

        // Members
        Route::post('/members/invite', [ClassMemberController::class, 'invite'])->name('members.invite');
        Route::delete('/members/{user}', [ClassMemberController::class, 'remove'])->name('members.remove');
        Route::post('/members/{user}/mute', [ClassMemberController::class, 'toggleMute'])->name('members.mute');

        // Comments
        Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
        Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
        Route::post('/comments/{comment}/vote', [CommentController::class, 'vote'])->name('comments.vote');
        Route::get('/comments/load/{commentableType}/{commentableId}', [CommentController::class, 'loadComments'])->name('comments.load');
        Route::get('/comments/{comment}/replies', [CommentController::class, 'loadReplies'])->name('comments.replies');
    });

    // Group Hub routes
    Route::post('/groups', [\App\Http\Controllers\GroupController::class, 'store'])->name('groups.store');
    Route::post('/groups/{group}/nudges', [\App\Http\Controllers\GroupController::class, 'nudgeAll'])->name('groups.nudge-all');
    Route::post('/groups/{group}/nudges/{user}', [\App\Http\Controllers\GroupController::class, 'nudge'])->name('groups.nudge');
    Route::post('/groups/{group}/escalate/{user}', [\App\Http\Controllers\GroupController::class, 'escalate'])->name('groups.escalate');
    Route::post('/groups/{group}/subtasks', [\App\Http\Controllers\GroupController::class, 'storeSubtask'])->name('groups.subtasks.store');
    Route::post('/groups/subtasks/{subtask}/toggle', [\App\Http\Controllers\GroupController::class, 'toggleSubtask'])->name('groups.subtasks.toggle');
    Route::post('/groups/subtasks/{subtask}/take', [\App\Http\Controllers\GroupController::class, 'takeSubtask'])->name('groups.subtasks.take');

    // Classwork & Submissions
    Route::prefix('/classes/{classroom}/classwork')->name('classwork.')->group(function () {
        Route::get('/create', [ClassworkController::class, 'create'])->name('create');
        Route::post('/', [ClassworkController::class, 'store'])->name('store');
        Route::get('/{classwork}', [ClassworkController::class, 'show'])->name('show');
        Route::put('/{classwork}', [ClassworkController::class, 'update'])->name('update');
        Route::delete('/{classwork}', [ClassworkController::class, 'destroy'])->name('destroy');
        
        // Student Submission Actions
        Route::post('/{classwork}/submissions/{submission}/turnin', [\App\Http\Controllers\SubmissionController::class, 'turnIn'])->name('submissions.turnin');
        Route::post('/{classwork}/submissions/{submission}/unsubmit', [\App\Http\Controllers\SubmissionController::class, 'unsubmit'])->name('submissions.unsubmit');
        Route::post('/{classwork}/submissions/{submission}/attachments', [\App\Http\Controllers\SubmissionController::class, 'uploadAttachments'])->name('submissions.attachments');
        
        // Grading
        Route::get('/{classwork}/grading', [GradingController::class, 'show'])->name('grading');
        Route::post('/{classwork}/submissions/{submission}/grade', [GradingController::class, 'grade'])->name('submissions.grade');
        Route::post('/{classwork}/submissions/return', [GradingController::class, 'returnSubmissions'])->name('submissions.return');
    });

    // Attachment deletion
    Route::delete('/attachments/{attachment}', [\App\Http\Controllers\AttachmentController::class, 'destroy'])->name('attachments.destroy');

    // Grading Export
    Route::get('/classes/{classroom}/grading/export', [GradingController::class, 'export'])->name('grading.export');

    // Attachments preview
    Route::get('/attachments/{attachment}/preview', [\App\Http\Controllers\AttachmentController::class, 'preview'])->name('attachments.preview');
    Route::get('/attachments/{attachment}/zip-read', [\App\Http\Controllers\AttachmentController::class, 'readZipFile'])->name('attachments.zipRead');

    // Materials download & preview
    Route::get('/materials/{material}/download', [\App\Http\Controllers\MaterialController::class, 'download'])->name('materials.download');
    Route::get('/materials/{material}/preview', [\App\Http\Controllers\MaterialController::class, 'preview'])->name('materials.preview');
    Route::get('/materials/{material}/view', [\App\Http\Controllers\MaterialController::class, 'view'])->name('materials.view');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
});
