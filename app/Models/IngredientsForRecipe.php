<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IngredientsForRecipe extends Model
{
    use HasFactory;

    protected $table = 'ingredients_for_recipe';
    public $timestamps = false;

    protected $fillable = [
        'RecipeID',
        'IngredientID',
    ];

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }
    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }
}
