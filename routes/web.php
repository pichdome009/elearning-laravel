<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', fn() => redirect()->route('dashboard'));

// ── Authenticated users ──
Route::middleware('auth')->group(function () {

    // Dashboard (shows different view per role)
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');

    // Courses — read (all roles)
    Route::get('/courses',           [CourseController::class, 'index'])->name('courses.index');

    // Courses — write (teacher + admin only)
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('/courses/create',      [CourseController::class, 'create'])->name('courses.create');
        Route::post('/courses',            [CourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{id}/edit',   [CourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{id}',        [CourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{id}',     [CourseController::class, 'destroy'])->name('courses.destroy');
    });

    // Enrollment — student only
    Route::middleware('role:student')->group(function () {
        Route::post('/enroll/{courseId}',  [EnrollmentController::class, 'store'])->name('enroll.store');
        Route::delete('/enroll/{courseId}',[EnrollmentController::class, 'destroy'])->name('enroll.destroy');
    }); 

    // Admin only
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users',                   [UserController::class, 'index'])->name('users.index');
        Route::put('/users/{id}/role',         [UserController::class, 'updateRole'])->name('users.role');
        Route::delete('/users/{id}',           [UserController::class, 'destroy'])->name('users.destroy');
    });
});

require __DIR__ . '/auth.php';