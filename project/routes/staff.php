<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Staff\AuthController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\Staff\ProfileController;
use App\Http\Controllers\Staff\AttendanceController;
use App\Http\Controllers\Staff\TaskController;
use App\Http\Controllers\Staff\LeaveController;
use App\Http\Controllers\Staff\CollectionController;

Route::prefix('staff')->name('staff.')->group(function () {

    Route::middleware('guest:staff')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth:staff')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/password', [ProfileController::class, 'password'])->name('password');
        Route::post('/password', [ProfileController::class, 'updatePassword'])->name('password.update');

        // Attendance & GPS
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance');
        Route::get('/check-in', [AttendanceController::class, 'checkInForm'])->name('checkin');
        Route::post('/check-in', [AttendanceController::class, 'checkIn'])->name('checkin.submit');
        Route::post('/check-out/{tracking}', [AttendanceController::class, 'checkOut'])->name('checkout');

        // Tasks
        Route::get('/tasks', [TaskController::class, 'index'])->name('tasks');
        Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
        Route::post('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');

        // Leaves
        Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves');
        Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');

        // Salary
        Route::get('/salary', [ProfileController::class, 'salary'])->name('salary');

        // Collections (field officer)
        Route::get('/collections', [CollectionController::class, 'index'])->name('collections');
        Route::get('/collections/{sheet}', [CollectionController::class, 'show'])->name('collections.show');
    });
});
