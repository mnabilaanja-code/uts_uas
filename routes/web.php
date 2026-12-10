<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PointRedemptionController as AdminPointRedemptionController;
use App\Http\Controllers\Admin\WasteSubmissionController as AdminWasteSubmissionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Peserta\PointRedemptionController as PesertaPointRedemptionController;
use App\Http\Controllers\Peserta\WasteSubmissionController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        /** @var User $user */
        $user = Auth::user();

        return redirect()->route($user->dashboardRouteName());
    })->name('dashboard');

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:'.User::ROLE_ADMIN)
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('/submissions', [AdminWasteSubmissionController::class, 'history'])->name('submissions.history');
            Route::get('/submissions/pending', [AdminWasteSubmissionController::class, 'index'])->name('submissions.pending');
            Route::get('/submissions/{submission}', [AdminWasteSubmissionController::class, 'show'])->name('submissions.show');
            Route::patch('/submissions/{submission}/grade', [AdminWasteSubmissionController::class, 'grade'])->name('submissions.grade');
            Route::patch('/submissions/{submission}/approve', [AdminWasteSubmissionController::class, 'approve'])->name('submissions.approve');
            Route::patch('/submissions/{submission}/reject', [AdminWasteSubmissionController::class, 'reject'])->name('submissions.reject');

            Route::get('/redemptions', [AdminPointRedemptionController::class, 'index'])->name('redemptions.index');
            Route::patch('/redemptions/{redemption}/complete', [AdminPointRedemptionController::class, 'complete'])->name('redemptions.complete');
            Route::patch('/redemptions/{redemption}/reject', [AdminPointRedemptionController::class, 'reject'])->name('redemptions.reject');
        });

    Route::prefix('peserta')
        ->name('peserta.')
        ->middleware('role:'.User::ROLE_PESERTA)
        ->group(function () {
            Route::get('/dashboard', [WasteSubmissionController::class, 'index'])->name('dashboard');
            Route::get('/submissions', [WasteSubmissionController::class, 'history'])->name('submissions.index');
            Route::post('/submissions', [WasteSubmissionController::class, 'store'])->name('submissions.store');
            Route::get('/redemptions', [PesertaPointRedemptionController::class, 'index'])->name('redemptions.index');
            Route::post('/redemptions', [PesertaPointRedemptionController::class, 'store'])->name('redemptions.store');
        });
});
