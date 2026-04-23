<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\SocialController;

// Social Login Routes
Route::get('/auth/{provider}', [SocialController::class, 'redirect'])->name('auth.social');
Route::get('/auth/{provider}/callback', [SocialController::class, 'callback'])->name('auth.social.callback');

// Social Login Routes - Versi tanpa parameter
Route::get('/auth/google', [SocialController::class, 'redirectGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialController::class, 'callbackGoogle'])->name('auth.google.callback');

Route::get('/auth/facebook', [SocialController::class, 'redirectFacebook'])->name('auth.facebook');
Route::get('/auth/facebook/callback', [SocialController::class, 'callbackFacebook'])->name('auth.facebook.callback');

// Lupa Password
Route::get('/lupa-password', [ForgotPasswordController::class, 'showForm'])
    ->name('password.request');

Route::post('/lupa-password', [ForgotPasswordController::class, 'sendResetLink'])
    ->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showForm'])
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
    ->name('password.update');

// =====================
// LANDING
// =====================
Route::get('/', [HomeController::class, 'index'])->name('home');

// =====================
// AUTH
// =====================
Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);

Route::get('/logout-success', function () {
    return view('auth.logout');
})->name('logout.success');


// =====================
// SETELAH LOGIN
// =====================
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
// =====================
// PROFILE USER
// =====================
Route::get('/profile/edit',
    [ProfileController::class, 'edit']
)->name('profile.edit');

Route::put('/profile/update', [ProfileController::class, 'update'])
    ->name('profile.update');

Route::get('/profile/password', function(){
    return view('profile.password');
})->name('profile.password');

Route::get('/password/change', [ProfileController::class, 'showChangePassword'])
    ->name('password.change');

Route::post('/password/change', [ProfileController::class, 'changePassword'])
    ->name('password.change.update');

    // =====================
    // ALAT (ADMIN ONLY)
    // =====================
    Route::middleware('admin')->group(function () {

        Route::get('/alat', [AlatController::class, 'index'])->name('alat.index');
        Route::get('/alat/create', [AlatController::class, 'create'])->name('alat.create');
        Route::post('/alat', [AlatController::class, 'store'])->name('alat.store');

        Route::get('/alat/{id}/edit', [AlatController::class, 'edit'])->name('alat.edit');
        Route::put('/alat/{id}', [AlatController::class, 'update'])->name('alat.update');
        Route::delete('/alat/{id}', [AlatController::class, 'destroy'])->name('alat.destroy');
    });

    Route::middleware('admin')->group(function () {

    // Route yang udah ada...
    Route::get('/alat', [AlatController::class, 'index'])->name('alat.index');
    Route::get('/alat/create', [AlatController::class, 'create'])->name('alat.create');
    Route::post('/alat', [AlatController::class, 'store'])->name('alat.store');
    Route::get('/alat/{id}/edit', [AlatController::class, 'edit'])->name('alat.edit');
    Route::put('/alat/{id}', [AlatController::class, 'update'])->name('alat.update');
    Route::delete('/alat/{id}', [AlatController::class, 'destroy'])->name('alat.destroy');
    
    // Route baru untuk trash/restore
    Route::get('/alat/trash', [AlatController::class, 'trash'])->name('alat.trash');
    Route::post('/alat/{id}/restore', [AlatController::class, 'restore'])->name('alat.restore');
    Route::delete('/alat/{id}/force-delete', [AlatController::class, 'forceDelete'])->name('alat.forceDelete');
});


    // =====================
    // PENYEWAAN (SEMUA USER)
    // =====================
    Route::get('/penyewaan', [PenyewaanController::class, 'index'])
        ->name('penyewaan.index');

    Route::get('/penyewaan/create', [PenyewaanController::class, 'create'])
        ->name('penyewaan.create');

    Route::post('/penyewaan', [PenyewaanController::class, 'store'])
        ->name('penyewaan.store');

    Route::get('/penyewaan/{id}', [PenyewaanController::class, 'show'])
        ->name('penyewaan.show');
    
    Route::post('/penyewaan/{id}/selesai', [PenyewaanController::class, 'selesai'])
        ->name('penyewaan.selesai');

    // ADMIN ACTION
    Route::middleware('admin')->group(function () {

    Route::post('/penyewaan/{id}/approve',
        [PenyewaanController::class,'approve'])
        ->name('penyewaan.approve');

    Route::post('/penyewaan/{id}/selesai',
        [PenyewaanController::class,'selesai'])
        ->name('penyewaan.selesai');
    
    Route::post('/penyewaan/{id}/verifikasi',
    [PenyewaanController::class,'verifikasi'])
    ->name('penyewaan.verifikasi');

    Route::get('/penyewaan/{id}/transfer',
    [PenyewaanController::class,'transfer'])
    ->name('penyewaan.transfer');
});
    });
