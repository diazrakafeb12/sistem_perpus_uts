<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RackController;

Route::get('/', function () {
    return redirect('/login');
});
Route::get('/', function () {
    return redirect('/register');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
     ->middleware('auth')
     ->name('dashboard');

// Books - taruh SEBELUM resource
Route::get('books/create', [BookController::class, 'create'])
     ->middleware(['auth', 'role.admin'])
     ->name('books.create');
Route::post('books', [BookController::class, 'store'])
     ->middleware(['auth', 'role.admin'])
     ->name('books.store');
Route::resource('books', BookController::class)->except(['create','store']);

Route::resource('anggota', AnggotaController::class);
Route::resource('petugas', PetugasController::class);

// Kategori & Rak - khusus admin
Route::get('categories', [CategoryController::class, 'index'])->middleware('auth')->name('categories.index');
Route::resource('categories', CategoryController::class)->except(['index'])->middleware(['auth', 'role.admin']);

Route::get('racks', [RackController::class, 'index'])->middleware('auth')->name('racks.index');
Route::resource('racks', RackController::class)->except(['index'])->middleware(['auth', 'role.admin']);