<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/restaurantes', [RestaurantController::class, 'index'])->name('restaurants.index');
Route::get('/restaurantes/{restaurant}', [RestaurantController::class, 'show'])->name('restaurants.show');
Route::get('/categorias', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categorias/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::view('/contactos', 'contact')->name('contact');
Route::view('/dashboard', 'dashboard')->middleware('auth')->name('dashboard');
Route::view('/admin', 'admin.dashboard')->middleware(['auth', 'admin'])->name('admin.dashboard');

require __DIR__.'/auth.php';
