<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::redirect('/', 'recipes');
Route::resource('recipes', RecipeController::class);

Route::resource('/basket', UserController::class);
Route::resource('/myrecipes', UserController::class);
Route::resource('/favourites', UserController::class);

Route::middleware(['auth'])->group(function () {
    Route::get('/basket', [UserController::class, 'basket'])->name('user.basket');
    Route::get('/myrecipes', [UserController::class, 'myrecipes'])->name('user.myrecipes');
    Route::get('/favourites', [UserController::class, 'favourites'])->name('user.favourites');
});

require __DIR__.'/auth.php';

URL::forceScheme('https');