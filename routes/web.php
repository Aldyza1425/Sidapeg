<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Tampilkan form login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard & Admin Features (protected)
Route::middleware(['auth.admin'])->group(function () {
    Route::get('/dashboard', function () {
        $username = session('username');
        $user = \App\Models\User::where('username', $username)->first();
        return view('dashboard', [
            'username' => $username,
            'user' => $user,
            'latestUsers' => \App\Models\User::latest()->take(5)->get(),
        ]);
    })->name('dashboard');

    Route::resource('users', \App\Http\Controllers\UserController::class);
    Route::get('/analytics', [\App\Http\Controllers\AnalyticsController::class, 'index'])->name('analytics.index');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');

    // Messages
    Route::get('/messages', [\App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::delete('/messages/{message}', [\App\Http\Controllers\MessageController::class, 'destroy'])->name('messages.destroy');

    // Reports
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports', [\App\Http\Controllers\ReportController::class, 'generate'])->name('reports.generate');

    // Pegawai
    Route::get('/pegawai/export', [\App\Http\Controllers\PegawaiController::class, 'export'])->name('pegawai.export');
    Route::get('/pegawai/search', [\App\Http\Controllers\PegawaiController::class, 'search'])->name('pegawai.search');
    Route::resource('pegawai', \App\Http\Controllers\PegawaiController::class);

    // Profile
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
});

// Halaman utama redirect ke login
Route::get('/', function () {
    return redirect('/login');
});