<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClothesController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/clothes', [ClothesController::class, 'index'])
        ->middleware('role:manager|staff')
        ->name('clothes.index');

    Route::middleware(['role:manager'])->group(function () {

        Route::get('/clothes/create', [ClothesController::class, 'create'])
            ->name('clothes.create');

        Route::post('/clothes', [ClothesController::class, 'store'])
            ->name('clothes.store');

        Route::get('/clothes/{clothes}/edit', [ClothesController::class, 'edit'])
            ->name('clothes.edit');

        Route::put('/clothes/{clothes}', [ClothesController::class, 'update'])
            ->name('clothes.update');

        Route::delete('/clothes/{clothes}', [ClothesController::class, 'destroy'])
            ->name('clothes.destroy');
    });

    Route::middleware(['role:staff'])->group(function () {

        Route::get('/clothes/{clothes}/edit-stock', [ClothesController::class, 'editStock'])
            ->name('clothes.editStock');

        Route::put('/clothes/{clothes}/update-stock', [ClothesController::class, 'updateStock'])
            ->name('clothes.updateStock');
    });
});

require __DIR__.'/auth.php';
