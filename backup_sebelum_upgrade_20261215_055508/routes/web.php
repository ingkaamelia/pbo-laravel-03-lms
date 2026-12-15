<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubmissionController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// ---------- Tamu ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ---------- Khusus ADMIN (dosen): wajib didefinisikan sebelum route {course} ----------
    Route::middleware(EnsureRole::class.':admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except('show');

        Route::get('courses/create', [CourseController::class, 'create'])->name('courses.create');
        Route::post('courses', [CourseController::class, 'store'])->name('courses.store');
        Route::get('courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
        Route::put('courses/{course}', [CourseController::class, 'update'])->name('courses.update');
        Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

        Route::get('courses/{course}/modules/create', [ModuleController::class, 'create'])->name('modules.create');
        Route::post('courses/{course}/modules', [ModuleController::class, 'store'])->name('modules.store');
        Route::get('courses/{course}/modules/{module}/edit', [ModuleController::class, 'edit'])->name('modules.edit');
        Route::put('courses/{course}/modules/{module}', [ModuleController::class, 'update'])->name('modules.update');
        Route::delete('courses/{course}/modules/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');
        Route::post('courses/{course}/modules/{module}/questions', [QuestionController::class, 'store'])->name('questions.store');
        Route::delete('questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

        Route::post('courses/{course}/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        Route::get('assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
        Route::post('assignments', [AssignmentController::class, 'store'])->name('assignments.store');
        Route::get('assignments/{assignment}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');
        Route::put('assignments/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
        Route::delete('assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
        Route::post('submissions/{submission}/grade', [SubmissionController::class, 'grade'])->name('submissions.grade');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/{course}', [ReportController::class, 'show'])->name('reports.show');
        Route::get('reports/{course}/csv', [ReportController::class, 'csv'])->name('reports.csv');
    });

    // ---------- Semua user yang login ----------
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{course}', [CourseController::class, 'show'])->whereNumber('course')->name('courses.show');
    Route::get('courses/{course}/certificate', [CourseController::class, 'certificate'])->name('courses.certificate');
    Route::post('courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('courses.enroll');
    Route::delete('courses/{course}/enroll', [EnrollmentController::class, 'destroy'])->name('courses.unenroll');

    Route::get('courses/{course}/modules/{module}', [ModuleController::class, 'show'])->whereNumber('module')->name('modules.show');
    Route::post('courses/{course}/modules/{module}/complete', [ModuleController::class, 'complete'])->name('modules.complete');
    Route::post('courses/{course}/modules/{module}/quiz', [ModuleController::class, 'submitQuiz'])->name('modules.quiz');

    Route::get('assignments', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('assignments/{assignment}', [AssignmentController::class, 'show'])->whereNumber('assignment')->name('assignments.show');
    Route::post('assignments/{assignment}/submit', [SubmissionController::class, 'store'])->name('assignments.submit');
});
