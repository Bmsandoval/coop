<?php

use App\Http\Controllers\Api\SyncController;
use App\Http\Controllers\CognitoAuthController;
use App\Http\Controllers\Web\AuthSessionController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ManagementController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

Route::prefix('api/auth')->middleware('throttle:30,1')->group(function () {
    Route::get('/authorize', [CognitoAuthController::class, 'authorize']);
    Route::get('/cli-config', [CognitoAuthController::class, 'cliConfig']);
    Route::get('/cli/token', [CognitoAuthController::class, 'cliToken']);
    Route::post('/cli/refresh', [CognitoAuthController::class, 'cliRefresh']);
    Route::get('/token', [CognitoAuthController::class, 'token']);
    Route::post('/logout', [CognitoAuthController::class, 'logout']);

    Route::middleware('auth.cognito')->group(function () {
        Route::get('/me', [CognitoAuthController::class, 'me']);
    });
});

// Session (web) or Cognito Bearer token (CLI/desktop/mobile/remote MCP).
Route::middleware('auth.cognito')->prefix('api/v1')->group(function () {
    Route::get('/sync', [SyncController::class, 'pull']);
    Route::post('/sync', [SyncController::class, 'push']);
});

Route::redirect('/', '/app');

Route::prefix('app')->name('app.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/login', [AuthSessionController::class, 'showLogin'])->name('login')->middleware('guest');
    Route::get('/register', [AuthSessionController::class, 'showRegister'])->name('register')->middleware('guest');
    Route::get('/auth/redirect', [AuthSessionController::class, 'redirect'])->name('auth.redirect');
    Route::post('/logout', [AuthSessionController::class, 'logout'])->name('logout')->middleware('auth');

    Route::middleware('auth')->group(function () {
        Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
        Route::get('/teams/{team}', [TeamController::class, 'show'])->name('teams.show');
        Route::post('/teams/join', [TeamController::class, 'joinStore'])->name('teams.join.store');
        Route::post('/teams/switch', [TeamController::class, 'switchStore'])->name('teams.switch.store');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/management', [ManagementController::class, 'index'])->name('management')->middleware('manager');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });
});
