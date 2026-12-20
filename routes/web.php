<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReadingController;
use Illuminate\Support\Facades\Route;

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/', DashboardController::class)->name('dashboard');
Route::get('/dashboard', DashboardController::class);
Route::get('/surprise-me', [BookController::class, 'surprise'])->name('surprise-me');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('books', BookController::class)->except(['index', 'show']);
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    Route::patch('/book-requests/{bookRequest}', [BookRequestController::class, 'updateStatus'])
        ->name('book-requests.update-status');
});

Route::resource('books', BookController::class)->only(['index', 'show']);

Route::middleware('auth')->group(function () {
    Route::get('/reading', [ReadingController::class, 'index'])->name('reading.index');
    Route::put('/reading-challenge', [ReadingController::class, 'saveGoal'])->name('reading-challenge.update');
    Route::post('/books/{book}/reading-activity', [ReadingController::class, 'storeActivity'])
        ->name('reading-activities.store');
    Route::get('/book-requests', [BookRequestController::class, 'index'])->name('book-requests.index');
    Route::post('/book-requests', [BookRequestController::class, 'store'])->name('book-requests.store');
});
