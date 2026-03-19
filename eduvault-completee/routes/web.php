<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ReportController;

// ── Guest Routes ──────────────────────────────────────────────────────────
Route::middleware('guest.admin')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('auth.login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post')
         ->middleware('throttle.login');
});

Route::post('/logout', [AuthController::class, 'logout'])
     ->name('auth.logout')
     ->middleware('auth.admin');

// ── Authenticated Routes ──────────────────────────────────────────────────
Route::middleware(['auth.admin', 'log.activity'])->group(function () {

    Route::get('/', fn() => redirect()->route('students.index'))->name('home');

    // Students CRUD
    Route::resource('students', StudentController::class);

    // Grades
    Route::get('/grades',           [GradeController::class, 'index'])->name('grades.index');
    Route::patch('/grades/{grade}', [GradeController::class, 'update'])->name('grades.update');

    // Attendance
    Route::get('/attendance',           [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance',          [AttendanceController::class, 'store'])->name('attendance.store');
    Route::post('/attendance/mark-all', [AttendanceController::class, 'markAll'])->name('attendance.markAll');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

// ── Fallback 404 ──────────────────────────────────────────────────────────
Route::fallback(function () {
    return response()->view('errors.404', [
        'message' => 'The page you are looking for does not exist.',
    ], 404);
});
