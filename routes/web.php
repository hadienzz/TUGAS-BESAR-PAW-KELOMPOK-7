<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\GymProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RenewalController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'create'])->name('login');
    Route::post('/masuk', [AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->middleware('role:owner,staf,member')->name('dashboard');

    Route::middleware('role:owner,staf')->group(function () {
        Route::resource('member', MemberController::class)->only(['index'])->names('members');
        Route::get('/kehadiran', [AttendanceController::class, 'index'])->name('attendances.index');
        Route::get('/paket', [PackageController::class, 'index'])->name('packages.index');
        Route::get('/makanan', [FoodController::class, 'index'])->name('foods.index');
        Route::get('/perpanjangan', [RenewalController::class, 'index'])->name('renewals.index');
        Route::get('/profil', [GymProfileController::class, 'edit'])->name('profile.edit');
        Route::get('/wawancara', [GymProfileController::class, 'interview'])->name('interview.edit');
    });
    Route::middleware('role:staf')->group(function () {
        Route::resource('member', MemberController::class)->except(['index', 'show'])->names('members');
        Route::resource('makanan', FoodController::class)->except(['index', 'show', 'create'])->parameters(['makanan' => 'food'])->names('foods');
        Route::resource('paket', PackageController::class)->except(['index', 'show', 'create'])->parameters(['paket' => 'package'])->names('packages');
        Route::post('/kehadiran', [AttendanceController::class, 'store'])->name('attendances.store');
        Route::delete('/kehadiran/{attendance}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');
        Route::post('/member/{member}/pembayaran', [PaymentController::class, 'store'])->name('payments.store');
        Route::post('/perpanjangan/{renewal}/konfirmasi', [RenewalController::class, 'confirm'])->name('renewals.confirm');
        Route::put('/profil', [GymProfileController::class, 'update'])->name('profile.update');
        Route::put('/wawancara', [GymProfileController::class, 'updateInterview'])->name('interview.update');
    });
    Route::middleware('role:owner,staf')->get('/member/{member}', [MemberController::class, 'show'])->name('members.show');
    Route::get('/pembayaran/{payment}', [PaymentController::class, 'show'])->middleware('role:owner,staf,member')->name('payments.show');
    Route::middleware('role:member')->group(function () {
        Route::post('/membership/perpanjangan', [RenewalController::class, 'store'])->name('renewals.store');
        Route::post('/membership/check-in', [AttendanceController::class, 'store'])->name('member.checkin');
    });
    Route::middleware('role:owner')->group(function () {
        Route::get('/laporan', ReportController::class)->name('reports.index');
        Route::get('/laporan/export', [ReportController::class, 'export'])->name('reports.export');
    });
});
