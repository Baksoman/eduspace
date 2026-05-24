<?php

use App\Http\Controllers\EduSpaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EduSpaceController::class, 'home'])->name('home');
Route::post('/login', [EduSpaceController::class, 'login'])->name('login');
Route::post('/logout', [EduSpaceController::class, 'logout'])->name('logout');

Route::middleware('web')->group(function (): void {
    Route::get('/dashboard', [EduSpaceController::class, 'dashboard'])->name('dashboard');
    Route::get('/vault', [EduSpaceController::class, 'vault'])->name('vault');
    Route::get('/assignments/{assignment}', [EduSpaceController::class, 'assignment'])->name('assignments.show');
    Route::post('/assignments/{assignment}/submit', [EduSpaceController::class, 'submitAssignment'])->name('assignments.submit');
    Route::post('/assignments/{assignment}/undo', [EduSpaceController::class, 'undoAssignment'])->name('assignments.undo');
    Route::post('/forum/{thread}/upvote', [EduSpaceController::class, 'upvote'])->name('forum.upvote');
    Route::get('/group-hub/{group}', [EduSpaceController::class, 'groupHub'])->name('groups.show');
    Route::post('/group-hub/{group}/nudge/{member}', [EduSpaceController::class, 'nudge'])->name('groups.nudge');
    Route::post('/lecturer/reminders', [EduSpaceController::class, 'bulkReminder'])->name('lecturer.reminders');
    Route::get('/lecturer/helicopter', [EduSpaceController::class, 'helicopter'])->name('lecturer.helicopter');
    Route::get('/lecturer/grading', [EduSpaceController::class, 'grading'])->name('lecturer.grading');
    Route::post('/lecturer/grading', [EduSpaceController::class, 'saveGrade'])->name('lecturer.grading.save');
    Route::get('/lecturer/materials', [EduSpaceController::class, 'materials'])->name('lecturer.materials');
    Route::post('/lecturer/materials', [EduSpaceController::class, 'publishMaterial'])->name('lecturer.materials.publish');
});
