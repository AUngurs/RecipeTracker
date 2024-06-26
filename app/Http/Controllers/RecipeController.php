<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Recipe;
use App\Models\User;
use App\Models\Ingredient;
use App\Models\IngredientsForRecipe;
use App\Models\Favourite;

class RecipeController extends Controller
{
    public function create()
    {
        $ingredients = Ingredient::orderBy('name', 'asc')->get();
        return view('recipes.create', compact('ingredients'));
    }
    public function destroy($id)
    {
        $recipe = Recipe::findOrFail($id);
        Storage::disk('public')->delete($recipe->Picture);
        $recipe->delete();
        $user = Auth::user();
        $recipes = Recipe::all()->sortByDesc('created_at');
        return redirect()->route('user.myrecipes', compact('user', 'recipes'));
    }
    public function edit($id)
    {
        $all_ingredients = Ingredient::orderBy('name', 'asc')->get();
        $ingredients = DB::table('ingredients_for_recipe')
                ->join('ingredients', 'ingredients_for_recipe.IngredientID', '=', 'ingredients.id')
                ->select('ingredients.*')
                ->where('ingredients_for_recipe.RecipeID', $id)
                ->pluck('id')
                ->toArray();
        $recipe = Recipe::findOrFail($id);
        return view('recipes.edit', compact('recipe', 'ingredients', 'all_ingredients'));
    }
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
                ->orderBy('ingredients.Name', 'asc')
                ->get();

        return view('recipes.show', compact('recipe', 'users', 'ingredients'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'difficulty' => 'required|integer',
            'time' => 'required|integer|min:1',
            'country' => 'required|string|max:255',
            'ingredients' => 'array',
            'instructions' => 'required|string',
            'picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        $recipe = new Recipe();
        $recipe->Name = $request->input('name');
        $recipe->Difficulty = $request->input('difficulty');
        $recipe->Time = $request->input('time');
        $recipe->Country = $request->input('country');
        $recipe->UserID = auth()->id();
        $recipe->Instructions = $request->input('instructions');

        $file = $request->file('picture');
        $path = $file->store('images', 'public');
        $recipe->Picture = $path;

        $recipe->save();

        $ingredients = $request->input('ingredients', []);

        $data = [];
        foreach ($ingredients as $ingredient) {
            $data[] = [
                'RecipeID' => $recipe->id,
                'IngredientID' => $ingredient,
            ];
        }

        IngredientsForRecipe::insert($data);

        $user = Auth::user();
        $recipes = Recipe::all()->sortByDesc('created_at');

        return redirect()->route('user.myrecipes', compact('user', 'recipes'));
    }
    public function toggleFavourite($id)
    {
        $user = Auth::user();
        
        $favourite = Favourite::where('UserID', $user->id)
                            ->where('RecipeID', $id)
                            ->first();

        if($favourite) {
            Favourite::where('UserID', $user->id)
                     ->where('RecipeID', $id)
                     ->delete();
            $isFavourite = false;
        }else{
            Favourite::create([
                'UserID' => $user->id,
                'RecipeID' => $id,
            ]);
            $isFavourite = true;
        }

        return response()->json(['isFavourite' => $isFavourite]);

        
    }
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'difficulty' => 'required|integer',
            'time' => 'required|integer|min:1',
            'country' => 'required|string|max:255',
            'ingredients' => 'array',
            'instructions' => 'required|string'
        ]);

        $recipe = Recipe::findOrFail($id);
        $recipe->Name = $request->input('name');
        $recipe->Difficulty = $request->input('difficulty');
        $recipe->Time = $request->input('time');
        $recipe->Country = $request->input('country');
        $recipe->UserID = auth()->id();
        $recipe->Instructions = $request->input('instructions');

        if($request->hasFile('picture')){
            $request->validate([
                'picture' => 'image|mimes:jpeg,png,jpg,gif|max:10240'
            ]);
            Storage::disk('public')->delete($recipe->Picture);
            $file = $request->file('picture');
            $path = $file->store('images', 'public');
            $recipe->Picture = $path;
        }

        $recipe->save();

        DB::table('ingredients_for_recipe')->where('RecipeID', $recipe->id)->delete();

        $ingredients = $request->input('ingredients', []);
        $data = [];
        foreach ($ingredients as $ingredient) {
            $data[] = [
                'RecipeID' => $recipe->id,
                'IngredientID' => $ingredient,
            ];
        }

        IngredientsForRecipe::insert($data);

        $user = Auth::user();
        $recipes = Recipe::all()->sortByDesc('created_at');

        return redirect()->route('user.myrecipes', compact('user', 'recipes'));
    }
}
