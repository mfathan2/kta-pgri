

<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\Home::class)->name('home');

// Profile Completion & Status Routes (must be before dashboard to intercept)
Route::middleware(['auth', 'profile.check'])->group(function () {
    Route::get('/profile/complete', \App\Livewire\ProfileComplete::class)->name('profile.complete');
    Route::get('/profile/status/pending', \App\Livewire\ProfileStatusPending::class)->name('profile.status.pending');
    Route::get('/profile/status/rejected', \App\Livewire\ProfileStatusRejected::class)->name('profile.status.rejected');
});

// Livewire Dashboard Route (with profile check middleware)
Route::get('/dashboard', \App\Livewire\DashboardNew::class)
    ->middleware(['auth', 'profile.check'])
    ->name('dashboard');

// Fallback jika Fortify belum mendaftarkan route /masuk dan /daftar
Route::get('/masuk', function () {
    return view('auth.login');
})->name('login');

// Route POST /masuk untuk login Fortify
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

Route::post('/masuk', [AuthenticatedSessionController::class, 'store'])->name('login.store');

Route::get('/daftar', function () {
    return view('auth.register');
})->name('register');

// Route edit profile tanpa id, otomatis ke profile milik user yang sedang login
Route::get('/profile/edit', \App\Livewire\Profile::class)
    ->middleware(['auth', 'profile.check'])
    ->name('profile.edit.me');

// KTA Download Route
Route::get('/kta/download/{ktaCard?}', [\App\Http\Controllers\KtaController::class, 'download'])
    ->middleware('auth')
    ->name('kta.download');

// Document View Route (Private files)
Route::get('/documents/{userId}/{documentType}', [\App\Http\Controllers\DocumentController::class, 'showUserDocument'])
    ->middleware('auth')
    ->name('documents.show');

// Member Profile Documents Route (foto, ktp_file, ijazah_file)
Route::get('/documents/view/{type}/{filename}', [\App\Http\Controllers\DocumentController::class, 'show'])
    ->middleware('auth')
    ->name('documents.view');

// Settings Route
Route::get('/settings', \App\Livewire\Settings::class)
    ->middleware(['auth', 'profile.check'])
    ->name('settings');

// Profile submissions
// Route::post('/profile/submissions', [\App\Http\Controllers\ProfileSubmissionController::class, 'submit'])->middleware('auth')->name('profile.submissions.submit');

// Admin approval (simple example, protect with role middleware in production)
// Route::post('/admin/profile/submissions/{submission}/approve', [\App\Http\Controllers\ProfileSubmissionController::class, 'approve'])->middleware('auth')->name('admin.profile.submissions.approve');
