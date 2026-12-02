<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Pendaftaran publik tanpa login
Route::get('/pendaftaran', [PublicRegistrationController::class, 'create'])
    ->name('public-registration.create');

Route::post('/pendaftaran', [PublicRegistrationController::class, 'store'])
    ->name('public-registration.store');

// Ketersediaan kursus
Route::get('/courses/{course}/availability', function (
    \App\Models\Course $course
) {
    return response()->json([
        'course' => $course->name,
        'remaining' => max(
            0,
            $course->quota - $course->enrollments()->count()
        ),
        'status' => $course->status,
    ]);
})->name('courses.availability');

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Lupa dan reset password
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->middleware('guest')
    ->name('password.update');

// Semua pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::get('/profile', [AuthController::class, 'profile'])
        ->name('profile');

    Route::put('/profile', [AuthController::class, 'updateProfile'])
        ->name('profile.update');

    Route::put('/profile/password', [AuthController::class, 'updatePassword'])
        ->name('profile.password.update');
        
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    
    // Fitur Admin dan Operator
    Route::middleware('role:admin,operator')->group(function () {

        // Kursus: lihat, tambah, detail, edit, dan update
        Route::resource('courses', CourseController::class)
            ->except(['destroy']);

        // Peserta: lihat, tambah, detail, edit, dan update
        Route::resource('participants', ParticipantController::class)
            ->except(['destroy']);

        // Enrollment untuk petugas
        Route::resource('enrollments', EnrollmentController::class)
            ->only(['index', 'create', 'store']);
    });

    // Khusus Admin: hapus kursus dan peserta
    Route::middleware('role:admin')->group(function () {

        Route::resource('users', UserController::class)
            ->except(['show']);

        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
            ->name('courses.destroy');

        Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])
            ->name('participants.destroy');

    });
});
