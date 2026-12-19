<?php

use App\Http\Controllers\Admin\ClaimController as AdminClaimController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\ClaimController as StudentClaimController;
use App\Http\Controllers\Student\ItemController as StudentItemController;
use App\Http\Controllers\Student\ReportController as StudentReportController;
use App\Http\Controllers\Student\ReturnController as StudentReturnController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:mahasiswa'])->prefix('student')->name('student.')->group(function (): void {
    Route::get('/dashboard', fn () => view('student.dashboard'))->name('dashboard');
    Route::get('/barang-hilang', [StudentItemController::class, 'lost'])->name('items.lost');
    Route::get('/barang-ditemukan', [StudentItemController::class, 'found'])->name('items.found');
    Route::get('/barang/{type}/{id}', [StudentItemController::class, 'show'])
        ->whereIn('type', ['hilang', 'ditemukan'])
        ->name('items.show');
    Route::get('/barang/ditemukan/{id}/klaim', [StudentClaimController::class, 'create'])->name('claims.create');
    Route::post('/barang/ditemukan/{id}/klaim', [StudentClaimController::class, 'store'])->name('claims.store');
    Route::get('/pengembalian-saya', [StudentReturnController::class, 'myReturns'])->name('returns.index');
    Route::get('/notifikasi', [StudentReturnController::class, 'notifications'])->name('notifications.index');
    Route::get('/pengembalian/{id}', [StudentReturnController::class, 'show'])->name('returns.show');
    Route::post('/pengembalian/{id}/keputusan', [StudentReturnController::class, 'decide'])->name('returns.decide');
    Route::get('/barang/hilang/{id}/pengembalian', [StudentReturnController::class, 'create'])->name('returns.create');
    Route::post('/barang/hilang/{id}/pengembalian', [StudentReturnController::class, 'store'])->name('returns.store');
    Route::get('/laporan-saya', [StudentReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan-saya/{laporanId}/pengajuan-masuk', [StudentReturnController::class, 'incoming'])->name('reports.returns');
    Route::get('/lapor-barang', [StudentReportController::class, 'create'])->name('reports.create');
    Route::post('/lapor-barang', [StudentReportController::class, 'store'])->name('reports.store');
    Route::get('/klaim-saya', [StudentClaimController::class, 'index'])->name('claims.index');
    Route::get('/klaim/{id}', [StudentClaimController::class, 'show'])->name('claims.show');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/{id}', [AdminReportController::class, 'show'])->name('reports.show');
    Route::patch('/laporan/{id}/status', [AdminReportController::class, 'updateStatus'])->name('reports.updateStatus');
    Route::delete('/laporan/{id}', [AdminReportController::class, 'destroy'])->name('reports.destroy');
    Route::get('/klaim', [AdminClaimController::class, 'index'])->name('claims.index');
    Route::get('/klaim/{id}', [AdminClaimController::class, 'show'])->name('claims.show');
    Route::post('/klaim/{id}/verifikasi', [AdminClaimController::class, 'verify'])->name('claims.verify');
    Route::post('/klaim/{id}/penyerahan', [AdminClaimController::class, 'handover'])->name('claims.handover');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
