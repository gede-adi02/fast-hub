<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\AspirationController as UserAspirationController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\EventRegistrationController as UserEventRegistrationController;
use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrkemasController as AdminOrkemasController;
use App\Http\Controllers\Admin\OrkemasMemberController as AdminOrkemasMemberController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AspirationController as AdminAspirationController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\AnnouncementAttachmentController;
use App\Http\Controllers\ProfileController;

// ---------- Publik (Pengunjung, User, Admin) ----------
Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/orkemas', [PublicController::class, 'orkemasIndex'])->name('orkemas.index');
Route::get('/orkemas/{orkemas}', [PublicController::class, 'orkemasShow'])->name('orkemas.show');

Route::get('/pengumuman', [PublicController::class, 'announcementsIndex'])->name('announcements.index');
Route::get('/pengumuman/{announcement}', [PublicController::class, 'announcementsShow'])->name('announcements.show');

Route::get('/pengumuman/{announcement}/lampiran', [AnnouncementAttachmentController::class, 'show'])->name('announcements.attachment');

Route::get('/event', [PublicController::class, 'eventsIndex'])->name('events.index');
Route::get('/event/{event}', [PublicController::class, 'eventsShow'])->name('events.show');

// ---------- Guest Only (belum login) ----------
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:30,1')
        ->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.store');
});

// ---------- Terautentikasi (User & Admin) ----------
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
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
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // UC13: Kelola Orkemas
        Route::resource('orkemas', AdminOrkemasController::class)
            ->parameters(['orkemas' => 'orkemas'])
            ->names('orkemas');

        // UC14: Kelola Anggota Orkemas (scoped agar {member} selalu milik {orkemas})
        Route::scopeBindings()->group(function (): void {
            Route::post('/orkemas/{orkemas}/anggota', [AdminOrkemasMemberController::class, 'store'])
                ->name('orkemas.members.store');
            Route::get('/orkemas/{orkemas}/anggota/{member}/edit', [AdminOrkemasMemberController::class, 'edit'])
                ->name('orkemas.members.edit');
            Route::put('/orkemas/{orkemas}/anggota/{member}', [AdminOrkemasMemberController::class, 'update'])
                ->name('orkemas.members.update');
            Route::delete('/orkemas/{orkemas}/anggota/{member}', [AdminOrkemasMemberController::class, 'destroy'])
                ->name('orkemas.members.destroy');
        });

        // UC15: Kelola Kategori
        Route::resource('kategori', AdminCategoryController::class)
            ->except(['show'])
            ->parameters(['kategori' => 'category'])
            ->names('categories');

        // UC16: Kelola Pengumuman
        Route::resource('pengumuman', AdminAnnouncementController::class)
            ->except(['show'])
            ->parameters(['pengumuman' => 'announcement'])
            ->names('announcements');
        Route::patch('/pengumuman/{announcement}/publikasikan', [AdminAnnouncementController::class, 'publish'])
            ->name('announcements.publish');
        Route::patch('/pengumuman/{announcement}/arsipkan', [AdminAnnouncementController::class, 'archive'])
            ->name('announcements.archive');

        // UC17: Kelola Event
        Route::resource('event', AdminEventController::class)
            ->except(['show'])
            ->parameters(['event' => 'event'])
            ->names('events');
        Route::patch('/event/{event}/tutup', [AdminEventController::class, 'close'])
            ->name('events.close');
        Route::patch('/event/{event}/buka', [AdminEventController::class, 'reopen'])
            ->name('events.reopen');

        // UC18: Verifikasi Pendaftar Event (scoped agar {registration} selalu milik {event})
        Route::scopeBindings()->group(function (): void {
            Route::get('/event/{event}/pendaftar', [AdminEventController::class, 'registrations'])
                ->name('events.registrations');
            Route::patch('/event/{event}/pendaftar/{registration}/setujui', [AdminEventController::class, 'approveRegistration'])
                ->name('events.registrations.approve');
            Route::patch('/event/{event}/pendaftar/{registration}/tolak', [AdminEventController::class, 'rejectRegistration'])
                ->name('events.registrations.reject');
        });

        // UC19: Tinjau dan Tanggapi Aspirasi
        Route::get('/aspirasi', [AdminAspirationController::class, 'index'])
            ->name('aspirations.index');
        Route::get('/aspirasi/{aspiration}', [AdminAspirationController::class, 'show'])
            ->name('aspirations.show');
        Route::patch('/aspirasi/{aspiration}/tanggapi', [AdminAspirationController::class, 'respond'])
            ->name('aspirations.respond');

        // UC20: Kelola Akun User
        Route::resource('user', AdminUserController::class)
            ->except(['show'])
            ->parameters(['user' => 'user'])
            ->names('users');

        // UC21: Kelola Akun Admin
        Route::resource('admin-akun', AdminAccountController::class)
            ->except(['show'])
            ->parameters(['admin-akun' => 'admin'])
            ->names('admins');
    });