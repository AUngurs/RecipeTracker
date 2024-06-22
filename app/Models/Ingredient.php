<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasFactory;

    protected $table = 'ingredients';

    protected $fillable = [
        'Name',
    ];

    public function baskets()
    {
        return $this->hasMany(Basket::class);
    }
    public function ingredientsForRecipe()
    {
        return $this->hasMany(IngredientsForRecipe::class);
    }
}
