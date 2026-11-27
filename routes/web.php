<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserFileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SchoolYearController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\RegistrationController;

Route::get('/', function () {
    return view('welcome');
});

// Login
Route::get('/signin', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/signin', [AuthController::class, 'login'])->name('proses_signin');

// Registrasi
Route::get('/signup', [AuthController::class, 'showSignupForm'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('proses_signup');

// Get Image
Route::get('storage/images/{path}/{imageName}', [DashboardController::class, 'displayImage'])->name('getImage');

// Midtrans Server Notification (dikecualikan dari CSRF via middleware)
Route::post('/payment/notification', [PaymentController::class, 'notification'])->name('payment.notification');

Route::group(['middleware' => 'auth'], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::group(['middleware' => ['role:admin|kepalasekolah']], function () {
        // User Registration
        Route::resource('/registration', RegistrationController::class)->except('create', 'store', 'edit', 'destroy');
        Route::get('/registration/export/pdf', [RegistrationController::class, 'exportPdf'])->name('registration.export.pdf');
        Route::get('/regis-acc', [RegistrationController::class, 'accepted'])->name('regis-acc.index');
        Route::get('/regis-acc/{id}', [RegistrationController::class, 'showAcc'])->name('regis-acc.show');
        Route::put('/regis-acc/{id}', [RegistrationController::class, 'update'])->name('regis-acc.update');
        Route::get('/regis-acc/export/pdf', [RegistrationController::class, 'exportPdfAcc'])->name('regis-acc.export.pdf');
// Laporan Peserta
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
        Route::get('/laporan/accepted', [LaporanController::class, 'accepted'])->name('laporan.accepted');
        Route::get('/laporan/accepted/{id}', [LaporanController::class, 'showAcc'])->name('laporan.show');
        Route::get('/laporan/accepted/export/pdf', [LaporanController::class, 'exportPdfAccepted'])->name('laporan.accepted.export.pdf');       
        Route::get('/laporan/print', [LaporanController::class, 'print'])->name('laporan.print');


        // Master School Year
        Route::resource( '/school-year', SchoolYearController::class)->except('show');
        // Master Announcement
        Route::resource( '/announcement', AnnouncementController::class)->except('show');
        // Master User
        Route::resource( '/users', UserController::class)->except('create', 'store', 'show', 'edit', 'destroy');   
    });

    Route::group(['middleware' => ['role:user']], function () {
        // ── Pembayaran ──────────────────────────────────────────────────────
        Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
        Route::post('/payment/create', [PaymentController::class, 'create'])->name('payment.create');
        Route::get('/payment/finish', [PaymentController::class, 'finish'])->name('payment.finish');
        Route::post('/payment/simulate', [PaymentController::class, 'simulate'])->name('payment.simulate');

        // User Profile
        Route::resource('/profile', UserProfileController::class)->except('create', 'store', 'show', 'edit', 'destroy');
        // user file (hanya bisa diakses jika sudah bayar — dicek di controller)
        Route::resource( '/file', UserFileController::class)->except('create', 'store', 'show', 'edit', 'destroy');    
    });

   Route::view('/admin/calon_peserta', 'cms.pages.calon_peserta.index')->name('admin.calon_peserta.index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
