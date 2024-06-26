<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserController extends Controller
{
    public function basket()
    {
        $user = Auth::user();
        $user_ingredients = DB::table('baskets')
                ->join('ingredients', 'baskets.IngredientID', '=', 'ingredients.id')
                ->select('ingredients.*')
                ->where('baskets.UserID', $user->id)
                ->pluck('id')
                ->toArray();
        $all_ingredients = Ingredient::orderBy('Name', 'asc')->get();
        return view('user.basket', compact('user', 'user_ingredients', 'all_ingredients'));
    }
    public function myrecipes()
    {
        $user = Auth::user();
        $recipes = Recipe::where('UserID', $user->id)->get()->sortByDesc('created_at');
        return view('user.myrecipes', compact('user', 'recipes'));
    }
    public function favourites()
    {
        $users = User::all();
        $recipes = DB::table('favourites')
            ->join('recipes', 'favourites.RecipeID', '=', 'recipes.id')
            ->select('recipes.*')
            ->where('favourites.UserID', Auth::user()->id)
            ->get()
            ->sortByDesc('created_at');
        return view('user.favourites', compact('users', 'recipes'));
    }
    public function updateIngredients(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'ingredients' => 'required|array',
            'ingredients.*' => 'exists:ingredients,id',
        ]);

        DB::table('baskets')->where('UserID', $user->id)->delete();

        $ingredients = $request->input('ingredients', []);

        $data = [];
        foreach ($ingredients as $ingredient) {
            $data[] = [
                'UserID' => $user->id,
                'IngredientID' => $ingredient,
            ];
        }
        DB::table('baskets')->insert($data);

        return redirect()->route('user.basket');
    }
}
