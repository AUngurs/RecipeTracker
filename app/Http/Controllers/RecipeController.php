<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::all()->sortByDesc('created_at');
        $users = User::all();
        $countries = Recipe::distinct()->pluck('Country')->filter()->sort();
        return view('recipes.index', compact('recipes', 'users', 'countries'));
    }
    public function show($id)
    {
        $recipe = Recipe::find($id);
        $users = User::all();
        $ingredients = DB::table('ingredients_for_recipe')
                ->join('ingredients', 'ingredients_for_recipe.IngredientID', '=', 'ingredients.id')
                ->select('ingredients.*')
                ->where('ingredients_for_recipe.RecipeID', $id)
                ->get();

        return view('recipes.show', compact('recipe', 'users', 'ingredients'));
    }
}
