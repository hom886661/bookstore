<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;

// Admin
Route::group([
    'prefix' => 'admin',
    'as' => 'admin.',
], function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Khi truy cập http://localhost:8000/admin/
    // Users

    // route('admin.users.index')
    Route::get('/', [UserController::class, 'index'])->name('users.index');
    Route::delete('/delete/{id}', [UserController::class, 'delete'])->name('users.delete');
    Route::get('/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/update/{id}', [UserController::class, 'update'])->name('users.update');
    Route::get('/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/store', [UserController::class, 'store'])->name('users.store');
});
