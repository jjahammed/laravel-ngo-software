<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\AuthController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\AccountController;
use App\Http\Controllers\Customer\LoanController;
use App\Http\Controllers\Customer\StatementController;
use App\Http\Controllers\Customer\ComplaintController;
use App\Http\Controllers\Customer\ProfileController;

Route::prefix('customer')->name('customer.')->group(function () {

    Route::middleware('guest:customer')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth:customer')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Accounts
        Route::get('/savings', [AccountController::class, 'savings'])->name('savings');
        Route::get('/savings/{account}', [AccountController::class, 'savingsShow'])->name('savings.show');
        Route::get('/dps', [AccountController::class, 'dps'])->name('dps');
        Route::get('/dps/{account}', [AccountController::class, 'dpsShow'])->name('dps.show');
        Route::get('/fdr', [AccountController::class, 'fdr'])->name('fdr');
        Route::get('/fdr/{account}', [AccountController::class, 'fdrShow'])->name('fdr.show');
        Route::get('/shares', [AccountController::class, 'shares'])->name('shares');

        // Loans
        Route::get('/loans', [LoanController::class, 'index'])->name('loans');
        Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');

        // Statements & passbook
        Route::get('/passbook', [StatementController::class, 'passbook'])->name('passbook');
        Route::get('/statements', [StatementController::class, 'requests'])->name('statements');
        Route::post('/statements', [StatementController::class, 'requestStore'])->name('statements.store');

        // Complaints
        Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints');
        Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/{ticket}', [ComplaintController::class, 'show'])->name('complaints.show');

        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/password', [ProfileController::class, 'password'])->name('password');
        Route::post('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    });
});
