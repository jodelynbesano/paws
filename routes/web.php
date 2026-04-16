<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\PetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PetController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/pets/create', [PetController::class, 'create'])->name('pets.create');
    Route::post('/dashboard/pets', [PetController::class, 'store'])->name('pets.store');
    Route::get('/dashboard/pets/{pet}/edit', [PetController::class, 'edit'])->name('pets.edit');
    Route::put('/dashboard/pets/{pet}', [PetController::class, 'update'])->name('pets.update');
    Route::delete('/dashboard/pets/{pet}', [PetController::class, 'destroy'])->name('pets.destroy');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
