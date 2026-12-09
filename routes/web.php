<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Provider\ProviderDashboardController;
use App\Http\Controllers\Provider\ProviderScholarshipController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Student\BookmarkController;
use App\Http\Controllers\Student\DocumentController;
use App\Http\Controllers\Student\StudentDashboardController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/beasiswa', [PublicController::class, 'catalog'])->name('scholarships.catalog');
Route::get('/kategori/{slug}', [PublicController::class, 'category'])->name('scholarships.category');
Route::get('/beasiswa/{slug}', [PublicController::class, 'show'])->name('scholarships.show');
Route::get('/panduan', [PublicController::class, 'guide'])->name('public.guide');
Route::get('/tentang', [PublicController::class, 'about'])->name('public.about');
Route::get('/kontak', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/kontak', [PublicController::class, 'submitContact'])->middleware('throttle:10,1')->name('public.contact.submit');
Route::get('/faq', [PublicController::class, 'faq'])->name('public.faq');
Route::get('/privasi', [PublicController::class, 'privacy'])->name('public.privacy');
Route::get('/syarat-ketentuan', [PublicController::class, 'terms'])->name('public.terms');
Route::post('/newsletter', [PublicController::class, 'subscribeNewsletter'])->middleware('throttle:10,1')->name('newsletter.subscribe');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
    Route::get('/lupa-sandi', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-sandi', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-sandi/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-sandi', [AuthController::class, 'resetPassword'])->name('password.update');

    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->middleware('throttle:20,1')->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('throttle:20,1')->name('auth.google.callback');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Email Verification
Route::middleware('auth')->group(function () {
    Route::get('/email/verifikasi', [AuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::get('/email/verifikasi/{id}/{hash}', [AuthController::class, 'verifyEmail'])->middleware('signed')->name('verification.verify');
    Route::post('/email/verifikasi/kirim-ulang', [AuthController::class, 'resendVerification'])->middleware('throttle:6,1')->name('verification.send');
});

// Redirect /dashboard based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    return redirect($user->dashboardRoute());
})->middleware(['auth', 'active'])->name('dashboard');

// Student (Pelajar) Routes
Route::prefix('pelajar')
    ->name('student.')
    ->middleware(['auth', 'active', 'role:student'])
    ->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'overview'])->name('dashboard');
        Route::get('/profil', [StudentDashboardController::class, 'profile'])->name('profile');
        Route::put('/profil', [StudentDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/prestasi', [StudentDashboardController::class, 'storeAchievement'])->name('achievements.store');
        Route::delete('/prestasi/{achievement}', [StudentDashboardController::class, 'deleteAchievement'])->name('achievements.destroy');

        Route::get('/cek-kelayakan', [StudentDashboardController::class, 'matching'])->name('matching');
        Route::post('/cek-kelayakan/hitung', [StudentDashboardController::class, 'recalculate'])->name('matching.recalculate');

        Route::get('/tracker', [BookmarkController::class, 'index'])->name('tracker');
        Route::post('/bookmark/{scholarship}', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');
        Route::patch('/tracker/{bookmark}', [BookmarkController::class, 'update'])->name('tracker.update');
        Route::post('/tracker/{bookmark}/dokumen/{document}', [BookmarkController::class, 'toggleDocument'])->name('tracker.document.toggle');
        Route::delete('/tracker/{bookmark}', [BookmarkController::class, 'destroy'])->name('tracker.destroy');

        Route::get('/dokumen', [DocumentController::class, 'index'])->name('documents');
        Route::post('/dokumen', [DocumentController::class, 'store'])->name('documents.store');
        Route::put('/dokumen/{document}', [DocumentController::class, 'replace'])->name('documents.replace');
        Route::get('/dokumen/{document}/pratinjau', [DocumentController::class, 'preview'])->name('documents.preview');
        Route::get('/dokumen/{document}/unduh', [DocumentController::class, 'download'])->name('documents.download');
        Route::delete('/dokumen/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

        Route::get('/notifikasi', [StudentDashboardController::class, 'notifications'])->name('notifications');
        Route::post('/notifikasi/{id}/baca', [StudentDashboardController::class, 'markNotificationRead'])->name('notifications.read');
        Route::post('/notifikasi/baca-semua', [StudentDashboardController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
        Route::put('/notifikasi/preferensi', [StudentDashboardController::class, 'updateNotificationPreferences'])->name('notifications.preferences');

        Route::get('/pengaturan', [StudentDashboardController::class, 'settings'])->name('settings');
        Route::put('/pengaturan/sandi', [StudentDashboardController::class, 'updatePassword'])->name('settings.password');
    });

// Provider (Mitra) Routes
Route::prefix('mitra')
    ->name('provider.')
    ->middleware(['auth', 'active', 'role:provider'])
    ->group(function () {
        Route::get('/dashboard', [ProviderDashboardController::class, 'overview'])->name('dashboard');
        Route::get('/profil', [ProviderDashboardController::class, 'profile'])->name('profile');
        Route::put('/profil', [ProviderDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profil/verifikasi', [ProviderDashboardController::class, 'uploadVerification'])->name('profile.verification');
        Route::get('/profil/verifikasi/{verification}/unduh', [ProviderDashboardController::class, 'downloadVerification'])->name('profile.verification.download');
        Route::delete('/profil/verifikasi/{verification}', [ProviderDashboardController::class, 'deleteVerification'])->name('profile.verification.delete');

        Route::get('/beasiswa', [ProviderScholarshipController::class, 'index'])->name('scholarships.index');
        Route::get('/beasiswa/buat', [ProviderScholarshipController::class, 'create'])->name('scholarships.create');
        Route::post('/beasiswa', [ProviderScholarshipController::class, 'store'])->name('scholarships.store');
        Route::get('/beasiswa/{scholarship}/ubah', [ProviderScholarshipController::class, 'edit'])->name('scholarships.edit');
        Route::put('/beasiswa/{scholarship}', [ProviderScholarshipController::class, 'update'])->name('scholarships.update');
        Route::post('/beasiswa/{scholarship}/ajukan', [ProviderScholarshipController::class, 'submitForReview'])->name('scholarships.submit');
        Route::delete('/beasiswa/{scholarship}', [ProviderScholarshipController::class, 'destroy'])->name('scholarships.destroy');

        Route::get('/analitik', [ProviderDashboardController::class, 'analytics'])->name('analytics');
        Route::get('/pendaftar', [ProviderDashboardController::class, 'applicants'])->name('applicants');
        Route::patch('/pendaftar/{bookmark}', [ProviderDashboardController::class, 'updateApplicantStatus'])->name('applicants.update');
        Route::get('/notifikasi', [ProviderDashboardController::class, 'notifications'])->name('notifications');
        Route::post('/notifikasi/baca-semua', [ProviderDashboardController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
        Route::get('/pengaturan', [ProviderDashboardController::class, 'settings'])->name('settings');
        Route::put('/pengaturan/sandi', [ProviderDashboardController::class, 'updatePassword'])->name('settings.password');
    });

// Administrator Routes
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'overview'])->name('dashboard');

        Route::get('/verifikasi-beasiswa', [AdminDashboardController::class, 'scholarshipQueue'])->name('scholarships.queue');
        Route::post('/verifikasi-beasiswa/{scholarship}/setujui', [AdminDashboardController::class, 'approveScholarship'])->name('scholarships.approve');
        Route::post('/verifikasi-beasiswa/{scholarship}/tolak', [AdminDashboardController::class, 'rejectScholarship'])->name('scholarships.reject');

        Route::get('/verifikasi-mitra', [AdminDashboardController::class, 'providerQueue'])->name('providers.queue');
        Route::post('/verifikasi-mitra/{provider}/verifikasi', [AdminDashboardController::class, 'verifyProvider'])->name('providers.verify');
        Route::post('/verifikasi-mitra/{provider}/tolak', [AdminDashboardController::class, 'rejectProvider'])->name('providers.reject');
        Route::get('/verifikasi-mitra/dokumen/{verification}/unduh', [AdminDashboardController::class, 'downloadProviderDoc'])->name('providers.doc.download');

        Route::get('/pengguna', [AdminDashboardController::class, 'users'])->name('users');
        Route::post('/pengguna', [AdminDashboardController::class, 'storeUser'])->name('users.store');
        Route::patch('/pengguna/{user}/peran', [AdminDashboardController::class, 'updateUserRole'])->name('users.role');
        Route::patch('/pengguna/{user}/status', [AdminDashboardController::class, 'toggleUserStatus'])->name('users.status');
        Route::delete('/pengguna/{user}', [AdminDashboardController::class, 'destroyUser'])->name('users.destroy');

        Route::get('/kategori-jenjang', [AdminDashboardController::class, 'categoriesAndLevels'])->name('categories');
        Route::post('/kategori', [AdminDashboardController::class, 'storeCategory'])->name('categories.store');
        Route::put('/kategori/{category}', [AdminDashboardController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/kategori/{category}', [AdminDashboardController::class, 'destroyCategory'])->name('categories.destroy');
        Route::post('/jenjang', [AdminDashboardController::class, 'storeEducationLevel'])->name('levels.store');
        Route::put('/jenjang/{level}', [AdminDashboardController::class, 'updateEducationLevel'])->name('levels.update');
        Route::delete('/jenjang/{level}', [AdminDashboardController::class, 'destroyEducationLevel'])->name('levels.destroy');

        Route::get('/log-sistem', [AdminDashboardController::class, 'logsAndSettings'])->name('logs');
        Route::put('/pengaturan', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
    });
