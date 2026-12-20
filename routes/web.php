<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\GymProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'create'])->name('login');
    Route::post('/masuk', [AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'destroy'])->name('logout');

    // ===== Owner dan Staf =====
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('member', MemberController::class)->names('members');

    Route::resource('makanan', FoodController::class)
        ->only(['index', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['makanan' => 'food'])
        ->names('foods');

    Route::get('/kehadiran', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('/kehadiran', [AttendanceController::class, 'store'])->name('attendances.store');
    Route::delete('/kehadiran/{attendance}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');

    Route::post('/member/{member}/pembayaran', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/pembayaran/{payment}', [PaymentController::class, 'show'])->name('payments.show');

    // ===== Khusus Owner =====
    Route::middleware('role:owner')->group(function () {
        Route::get('/profil', [GymProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [GymProfileController::class, 'update'])->name('profile.update');
        Route::get('/wawancara', [GymProfileController::class, 'interview'])->name('interview.edit');
        Route::put('/wawancara', [GymProfileController::class, 'updateInterview'])->name('interview.update');

        Route::resource('paket', PackageController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['paket' => 'package'])
            ->names('packages');

        Route::get('/laporan', ReportController::class)->name('reports.index');
        Route::get('/laporan/export', [ReportController::class, 'export'])->name('reports.export');
    });
});