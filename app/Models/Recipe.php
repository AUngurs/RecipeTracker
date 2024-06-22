<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $table = 'recipes';

    protected $fillable = [
        'UserID',
        'Country',
        'Name',
        'Instructions',
        'Time',
        'Difficulty',
        'Picture',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }
    public function favourites()
    {
        return $this->hasMany(Favourite::class);
    }
    public function ingredientsForRecipe()
    {
        return $this->hasMany(IngredientsForRecipe::class);
    }
}
