<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RuleController;
use App\Http\Controllers\Admin\ScoreEventController;
use App\Http\Controllers\IpManagementController;
use App\Http\Controllers\LoginLogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard Breeze : l'admin est redirigé vers son espace
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::get('/logs', [LoginLogController::class, 'index'])
            ->name('admin.logs');

        Route::get('/ips', [IpManagementController::class, 'index'])
            ->name('admin.ips');

        Route::get('/ips/{ip}', [IpManagementController::class, 'show'])
            ->name('admin.ips.show');

        Route::post('/ips/{ip}/block', [IpManagementController::class, 'block'])
            ->name('admin.ips.block');

        Route::post('/ips/{ip}/unblock', [IpManagementController::class, 'unblock'])
            ->name('admin.ips.unblock');

        Route::post('/ips/{ip}/whitelist', [IpManagementController::class, 'whitelist'])
            ->name('admin.ips.whitelist');

        Route::post('/ips/{ip}/unwhitelist', [IpManagementController::class, 'unwhitelist'])
            ->name('admin.ips.unwhitelist');

        Route::get('/events', [ScoreEventController::class, 'index'])
            ->name('admin.events');

        Route::get('/rules', [RuleController::class, 'index'])
            ->name('admin.rules');
    });

require __DIR__.'/auth.php';