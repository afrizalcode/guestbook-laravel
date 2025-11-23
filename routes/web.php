<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestbookController;
use App\Http\Controllers\AdminController;

Route::get('/', [GuestbookController::class, 'index']);
Route::post('/guestbook', [GuestbookController::class, 'store'])->name('guestbook.store');

Route::prefix('admin')->group(function() {
    Route::get('/login', [AdminController::class,'loginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class,'login'])->name('admin.login.submit');

    Route::middleware('auth:admin')->group(function() {
        Route::get('/dashboard', [AdminController::class,'dashboard'])->name('admin.dashboard');
        Route::delete('/guestbook/{id}', [AdminController::class,'destroy'])->name('admin.guestbook.destroy');
    });
});

