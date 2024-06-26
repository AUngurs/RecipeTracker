<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;

Route::middleware(['web', SetLocale::class])->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    Route::redirect('/', 'recipes');
    Route::resource('recipes', RecipeController::class);

    Route::resource('/basket', UserController::class);
    Route::resource('/myrecipes', UserController::class);
    Route::resource('/favourites', UserController::class);

    Route::middleware(['auth'])->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::get('/basket', [UserController::class, 'basket'])->name('user.basket');
        Route::get('/myrecipes', [UserController::class, 'myrecipes'])->name('user.myrecipes');
        Route::get('/favourites', [UserController::class, 'favourites'])->name('user.favourites');
        Route::delete('recipes/{id}', [RecipeController::class, 'destroy'])->name('recipes.destroy');
        Route::post('/updateIngredients', [UserController::class, 'updateIngredients'])->name('user.updateIngredients');
        Route::post('/recipes/{id}/favourite', [RecipeController::class, 'toggleFavourite'])->name('recipes.favourite');
        Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
        Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');
    });

    Route::post('/language', function (Request $request) {
        $request->session()->put('locale', $request->input('locale'));
        App::setLocale($request->input('locale'));
        return redirect()->back();
    })->name('language');

    require __DIR__.'/auth.php';

    URL::forceScheme('https');

});