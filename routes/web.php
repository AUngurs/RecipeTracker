<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\URL;

Route::resource('/', RecipeController::class);
Route::resource('recipes', RecipeController::class);

URL::forceScheme('https');