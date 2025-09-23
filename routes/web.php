<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public routes (tidak butuh login)
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes yang butuh login (authenticated users)
Route::middleware(['logincheck'])->group(function () {
    // Logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Main dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==================== ADMIN ROUTES ====================
    Route::middleware(['role:admin'])->group(function () {
        // Admin dashboard
        Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
        
        // User management
        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('/admin/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
        Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

        // Course management
        Route::get('/admin/courses', [CourseController::class, 'index'])->name('admin.courses.index');
        Route::get('/admin/courses/create', [CourseController::class, 'create'])->name('admin.courses.create');
        Route::post('/admin/courses', [CourseController::class, 'store'])->name('admin.courses.store');
        Route::get('/admin/courses/{course}', [CourseController::class, 'show'])->name('admin.courses.show');
        Route::get('/admin/courses/{course}/edit', [CourseController::class, 'edit'])->name('admin.courses.edit');
        Route::put('/admin/courses/{course}', [CourseController::class, 'update'])->name('admin.courses.update');
        Route::delete('/admin/courses/{course}', [CourseController::class, 'destroy'])->name('admin.courses.destroy');
    });

    // ==================== STUDENT ROUTES ====================
    Route::middleware(['role:student'])->group(function () {
        // Dashboard
        Route::get('/student/dashboard', [DashboardController::class, 'studentDashboard'])->name('student.dashboard');
        
        // Course list
        Route::get('/student/courses', [StudentController::class, 'courseList'])->name('student.courses.list');

        // ✅ Enroll course (sudah konsisten pakai enrollStudent)
        Route::post('/student/courses/{id}/enroll', [StudentController::class, 'enrollStudent'])->name('student.courses.enroll');
        
        // CRUD Student
        Route::get('/student/student_crud', [StudentController::class, 'index'])->name('student.crud.index');
        Route::get('/student/student_crud/create', [StudentController::class, 'create'])->name('student.crud.create');
        Route::post('/student/student_crud', [StudentController::class, 'store'])->name('student.crud.store');
        Route::get('/student/student_crud/{id}/edit', [StudentController::class, 'edit'])->name('student.crud.edit');
        Route::put('/student/student_crud/{id}', [StudentController::class, 'update'])->name('student.crud.update');
        Route::delete('/student/student_crud/{id}', [StudentController::class, 'destroy'])->name('student.crud.destroy');
    });
});
