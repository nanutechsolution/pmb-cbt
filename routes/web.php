<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\ExamController;
use App\Livewire\Frontend\ExamRun;
use App\Livewire\MonitoringLive;

// Redirect root ke halaman login peserta
Route::get('/', function () {
    return redirect()->route('login.peserta');
});

// Routes untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.peserta');
    Route::post('/login', [AuthController::class, 'login'])->name('login.peserta.submit');
});

// Routes untuk Peserta (Sudah Login)
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout.peserta');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.peserta');

    // Route Ujian Baru
    Route::get('/exam/{jadwal_id}/confirm', [ExamController::class, 'confirm'])->name('exam.confirm');
    Route::post('/exam/{jadwal_id}/start', [ExamController::class, 'start'])->name('exam.start');
    Route::get('/exam/run/{sesi_id}', ExamRun::class)->name('exam.run');
});
Route::get('/monitoring', MonitoringLive::class)->name('monitoring.live');

