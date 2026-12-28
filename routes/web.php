<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlumniAuthController;
use App\Http\Controllers\AlumniDocumentController;
use App\Http\Controllers\AlumniPasswordController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'netafarm')->name('home');
Route::view('/netafarm', 'netafarm')->name('netafarm');
Route::view('/tentang-kami', 'about')->name('about');
Route::view('/produk', 'products')->name('products');
Route::view('/cinematic', 'cinematic')->name('cinematic');
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::prefix('alumni')->name('alumni.')->group(function () {
    Route::get('/login', [AlumniAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AlumniAuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [AlumniAuthController::class, 'showRegistration'])->name('register');
    Route::post('/register', [AlumniAuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');

    Route::get('/forgot-password', [AlumniPasswordController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [AlumniPasswordController::class, 'sendResetLink'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [AlumniPasswordController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [AlumniPasswordController::class, 'reset'])->middleware('throttle:6,1')->name('password.update');

    Route::middleware('auth:alumni')->group(function () {
        Route::post('/logout', [AlumniAuthController::class, 'logout'])->name('logout');

        Route::get('/documents', [AlumniDocumentController::class, 'index'])->name('documents');
        Route::get('/documents/{document}/download', [AlumniDocumentController::class, 'download'])->name('documents.download');

        Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/documents', [AlumniDocumentController::class, 'adminIndex'])->name('documents');
            Route::post('/documents', [AlumniDocumentController::class, 'store'])->name('documents.store');
            Route::delete('/documents/{document}', [AlumniDocumentController::class, 'destroy'])->name('documents.destroy');
        });
    });
});
Route::middleware('auth')->prefix('elearning')->name('elearning.')->group(function () {
    Route::redirect('/dashboard', '/elearning/courses')->name('dashboard');
    Route::get('/courses', [CourseController::class, 'index'])->name('courses');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('/admin', [AdminController::class, 'index'])->middleware('role:super_admin')->name('admin');
    Route::get('/admin/alumni', [AdminController::class, 'alumni'])->middleware('role:super_admin')->name('admin.alumni');
    Route::get('/alumni', [AdminController::class, 'alumni'])->name('alumni');
    Route::post('/admin/students/{user}/status', [LearningController::class, 'updateStudentStatus'])->middleware('role:super_admin')->name('admin.students.status');
    Route::post('/admin/names/{user}/approve', [ProfileController::class, 'approveName'])->middleware('role:super_admin')->name('admin.names.approve');
    Route::post('/admin/names/{user}/reject', [ProfileController::class, 'rejectName'])->middleware('role:super_admin')->name('admin.names.reject');
    Route::post('/accounts', [AccountController::class, 'store'])->middleware('role:super_admin')->name('accounts.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profiles/{user}', [ProfileController::class, 'show'])->name('profiles.show');
    Route::middleware('role:mentor')->group(function () {
        Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
        Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
        Route::post('/courses/{course}/sections', [CourseController::class, 'storeSection'])->name('sections.store');
        Route::delete('/sections/{section}', [CourseController::class, 'destroySection'])->name('sections.destroy');
        Route::post('/sections/{section}/activities', [CourseController::class, 'storeActivity'])->name('activities.store');
        Route::post('/slots', [LearningController::class, 'storeSlot'])->name('slots.store');
        Route::put('/slots/{slot}', [LearningController::class, 'updateSlot'])->name('slots.update');
        Route::post('/requests/{studentMentorRequest}/approve', [LearningController::class, 'approveRequest'])->name('requests.approve');
        Route::post('/students/{user}/status', [LearningController::class, 'updateStudentStatus'])->name('students.status');
        Route::post('/materials', [LearningController::class, 'storeMaterial'])->name('materials.store');
        Route::post('/assignments', [LearningController::class, 'storeAssignment'])->name('assignments.store');
    });
    Route::middleware('role:student')->group(function () {
        Route::post('/mentor-requests/slot', [CourseController::class, 'requestMentor'])->name('mentor-requests.slot');
        Route::post('/course-requests', [CourseController::class, 'requestCourse'])->name('course-requests.store');
        Route::post('/activities/{activity}/complete', [CourseController::class, 'complete'])->name('activities.complete');
        Route::post('/activities/{activity}/submit', [CourseController::class, 'submit'])->name('activities.submit');
        Route::post('/mentor-requests', [LearningController::class, 'requestMentor'])->name('mentor-requests.store');
        Route::post('/assignments/{assignment}/submissions', [LearningController::class, 'submitAssignment'])->name('submissions.store');
    });
    Route::get('/submissions/{submission}/download', [CourseController::class, 'downloadSubmission'])->middleware('role:mentor,super_admin')->name('submissions.download');
});
