<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminPortfolioController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('/contact', [PortfolioController::class, 'store'])->name('contact.store');

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('guest')
    ->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

Route::get('/admin', [AdminPortfolioController::class, 'edit'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');
Route::post('/admin', [AdminPortfolioController::class, 'update'])
    ->middleware(['auth', 'admin'])
    ->name('admin.portfolio.update');
