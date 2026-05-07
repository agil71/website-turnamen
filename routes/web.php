<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

Route::get('/', [TournamentController::class, 'index'])->name('home');
Route::get('/turnamen/{tournament}', [TournamentController::class, 'show'])->name('tournaments.show');

Route::get('/daftar/{tournament}', [TeamController::class, 'create'])->name('teams.create');
Route::post('/daftar/{tournament}', [TeamController::class, 'store'])->name('teams.store');

Route::get('/status', [TeamController::class, 'status'])->name('status');
Route::post('/status', [TeamController::class, 'checkStatus'])->name('status.check');
Route::get('/tim/{team}/edit', [TeamController::class, 'edit'])->name('teams.edit');
Route::put('/tim/{team}', [TeamController::class, 'update'])->name('teams.update');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    Route::get('/tournaments', [AdminController::class, 'tournaments'])->name('admin.tournaments.index');
    Route::get('/tournaments/create', [AdminController::class, 'createTournament'])->name('admin.tournaments.create');
    Route::post('/tournaments', [AdminController::class, 'storeTournament'])->name('admin.tournaments.store');
    Route::get('/tournaments/{tournament}/edit', [AdminController::class, 'editTournament'])->name('admin.tournaments.edit');
    Route::put('/tournaments/{tournament}', [AdminController::class, 'updateTournament'])->name('admin.tournaments.update');
    Route::delete('/tournaments/{tournament}', [AdminController::class, 'destroyTournament'])->name('admin.tournaments.destroy');
    
    Route::get('/tournaments/{tournament}/peserta', [AdminController::class, 'participants'])->name('admin.participants.index');
    Route::post('/peserta/{team}/verify', [AdminController::class, 'verify'])->name('admin.participants.verify');
    Route::post('/peserta/{team}/reject', [AdminController::class, 'reject'])->name('admin.participants.reject');
});