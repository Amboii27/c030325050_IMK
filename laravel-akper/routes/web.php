<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\TrainingController as AdminTrainingController;
use App\Http\Controllers\Admin\TrainingScheduleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TrainingController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pelatihan', [TrainingController::class, 'index'])->name('trainings.index');
Route::get('/pelatihan/{slug}', [TrainingController::class, 'show'])->name('trainings.show');
Route::view('/tentang-pengembang', 'pages.developer')->name('developer');

// Panel Admin (Database Real MySQL: portal_akademi_keperawatan)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('trainings', AdminTrainingController::class);
    Route::resource('schedules', TrainingScheduleController::class)->except(['show']);
    Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
});
