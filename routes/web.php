<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RuanganController;

Route::get('/', [AuthController::class, 'showUserLogin'])->name('login.user');
Route::post('/login', [AuthController::class, 'loginUser']);



Route::get('/admin', [AuthController::class, 'showAdminLogin'])->name('login.admin');
Route::post('/admin/login', [AuthController::class, 'loginAdmin']);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard-admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('/ruangan', RuanganController::class)->except(['show', 'create', 'edit']);
});
