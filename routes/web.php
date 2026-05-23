<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\RombonganController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookingController::class, 'landing'])->name('landing');
Route::get('/login-admin', [BookingController::class, 'loginPage'])->name('login.page');
Route::get('/login', [BookingController::class, 'loginPage'])->name('login');
Route::post('/login', [BookingController::class, 'login'])->name('login.role');
Route::post('/register', [BookingController::class, 'register'])->name('register.user');
Route::post('/logout', [BookingController::class, 'logout'])->name('logout.role');
Route::get('/auth/google', [BookingController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [BookingController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::middleware(['auth', 'role:super_admin,admin,admin_umum,admin_anak,admin_teater,user'])->group(function () {
    Route::get('/input-kunjungan', [BookingController::class, 'inputPage'])->name('booking.input');
    Route::get('/data-rombongan', [BookingController::class, 'dataPage'])->name('booking.data');
    Route::get('/tentang-siperon', [BookingController::class, 'aboutPage'])->name('booking.about');
    Route::get('/booking/{booking}/bukti', [BookingController::class, 'bukti'])->name('booking.bukti');
    Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/proses', [BookingController::class, 'proses'])->name('booking.proses');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{booking}/edit', [BookingController::class, 'edit'])->name('booking.edit');
    Route::put('/booking/{booking}', [BookingController::class, 'update'])->name('booking.update');
});

Route::middleware(['auth', 'role:super_admin,admin,admin_umum,admin_anak,admin_teater'])->group(function () {
    Route::get('/dashboard', [BookingController::class, 'dashboard'])->name('dashboard');
    Route::get('/grafik-analisis', [BookingController::class, 'analysisPage'])->name('booking.analysis');
    Route::get('/monitoring', [BookingController::class, 'monitoringPage'])->name('booking.monitoring');
    Route::get('/booking', [BookingController::class, 'dashboard'])->name('booking.index');
    Route::get('/booking/export-pdf', [BookingController::class, 'exportPdf'])->name('booking.export-pdf');
    Route::patch('/booking/{booking}/approve', [BookingController::class, 'approve'])->name('booking.approve');
    Route::patch('/booking/{booking}/reject', [BookingController::class, 'reject'])->name('booking.reject');
    Route::delete('/booking/{booking}', [BookingController::class, 'destroy'])->name('booking.destroy');
    Route::post('/import-booking', [BookingController::class, 'import'])->name('booking.import');
    Route::get('/import', [ImportController::class, 'index'])->name('import.index');
    Route::post('/import', [ImportController::class, 'import'])->name('import.store');
    Route::get('/data', [ImportController::class, 'data'])->name('data.index');
});

Route::middleware(['auth', 'role:super_admin,admin'])->group(function () {
    Route::get('/developer-panel', [BookingController::class, 'developerPanel'])->name('developer.panel');
});

Route::get('/rombongan', [RombonganController::class, 'index'])->name('rombongan.index');
Route::get('/rombongan/create', [RombonganController::class, 'create'])->name('rombongan.create');
Route::post('/rombongan/store', [RombonganController::class, 'store'])->name('rombongan.store');
