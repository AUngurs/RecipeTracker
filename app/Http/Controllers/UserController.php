<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserController extends Controller
{
    public function basket()
    {
        $user = Auth::user();
        $ingredients = DB::table('baskets')
                ->join('ingredients', 'baskets.IngredientID', '=', 'ingredients.id')
                ->select('ingredients.*')
                ->where('baskets.UserID', $user->id)
                ->orderBy('ingredients.Name', 'asc')
                ->get();
        return view('user.basket', compact('user', 'ingredients'));
    }
    public function myrecipes()
    {
        $user = Auth::user();
        $recipes = DB::table('recipes')
            ->join('users', 'recipes.UserID', '=', 'users.id')
            ->select('recipes.*')
            ->where('recipes.UserID', $user->id)
            ->get();
        return view('user.myrecipes', compact('user', 'recipes'));
    }
    public function favourites()
    {
        $users = User::all();
        $recipes = DB::table('favourites')
            ->join('recipes', 'favourites.RecipeID', '=', 'recipes.id')
            ->select('recipes.*')
            ->where('favourites.UserID', Auth::user()->id)
            ->get();
        return view('user.favourites', compact('users', 'recipes'));
    }
}
