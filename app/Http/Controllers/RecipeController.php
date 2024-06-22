<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Models\User;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::all()->sortByDesc('created_at');
        $users = User::all();
        return view('recipes.index', compact('recipes', 'users'));
    }
    public function show(string $id)
    {
        $recipe = Recipe::find($id);
        $users = User::all();
        return view('recipes.show', compact('recipe', 'users'));
    }
}
