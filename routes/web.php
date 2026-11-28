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

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('categorias/{category}/apagar', [App\Http\Controllers\Admin\CategoryController::class, 'confirmDelete'])->name('categories.confirm-delete');
    Route::get('restaurantes/{restaurant}/apagar', [App\Http\Controllers\Admin\RestaurantController::class, 'confirmDelete'])->name('restaurants.confirm-delete');
    Route::resource('categorias', App\Http\Controllers\Admin\CategoryController::class)
        ->parameters(['categorias' => 'category'])->names('categories')->except('show');
    Route::resource('restaurantes', App\Http\Controllers\Admin\RestaurantController::class)
        ->parameters(['restaurantes' => 'restaurant'])->names('restaurants')->except('show');
});

require __DIR__.'/auth.php';
