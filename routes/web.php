<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\AspirationController as UserAspirationController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\EventRegistrationController as UserEventRegistrationController;

// ---------- Publik (Pengunjung, User, Admin) ----------
Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/orkemas', [PublicController::class, 'orkemasIndex'])->name('orkemas.index');
Route::get('/orkemas/{orkemas}', [PublicController::class, 'orkemasShow'])->name('orkemas.show');

Route::get('/pengumuman', [PublicController::class, 'announcementsIndex'])->name('announcements.index');
Route::get('/pengumuman/{announcement}', [PublicController::class, 'announcementsShow'])->name('announcements.show');

Route::get('/event', [PublicController::class, 'eventsIndex'])->name('events.index');
Route::get('/event/{event}', [PublicController::class, 'eventsShow'])->name('events.show');

// ---------- Guest Only (belum login) ----------
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// ---------- Terautentikasi (User & Admin) ----------
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ---------- Area User (Mahasiswa) ----------
Route::middleware(['auth', 'active', 'role:USER'])
    ->prefix('user')
    ->name('user.')
    ->group(function (): void {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        Route::get('/pendaftaran', [UserEventRegistrationController::class, 'index'])->name('events.index');
        Route::post('/event/{event}/daftar', [UserEventRegistrationController::class, 'store'])->name('events.register');
        Route::patch('/pendaftaran/{registration}/batal', [UserEventRegistrationController::class, 'cancel'])->name('events.cancel');

        Route::get('/aspirasi', [UserAspirationController::class, 'index'])->name('aspirations.index');
        Route::post('/aspirasi', [UserAspirationController::class, 'store'])->name('aspirations.store');
    });

// ---------- Area Admin ----------
Route::middleware(['auth', 'active', 'role:ADMIN'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', fn () => 'Dashboard Admin - ' . auth()->user()->full_name)
            ->name('dashboard');
    });