<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="view-transition" content="same-origin">
    <title>Recipe page</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
</head>

<body>

    <div class="container">
        <!-- Left sidebar for user controls -->
        <div class="sidebar">
            <!-- User profile picture (replace with actual image URL or code) -->
            <img src="{{ asset('images/profile.png') }}" alt="Profile Picture">
            <div>
                <!-- Buttons for user controls -->
                <button>Ingredient Basket</button>
                <button>My Recipes</button>
                <button>Favourites</button>
            </div>
        </div>

        <!-- Right side for recipes -->
        <div class="recipes">
            @foreach ($recipes as $recipe)
                <div class="recipe">
                    <h2><a href="{{ route('recipes.show', $recipe->id) }}">{{ $recipe->Name }}</a></h2>
                    <p>A recipe by {{ $users->where('id', $recipe->UserID)->first()->name }} published on {{$recipe->created_at->format('d.m.y')}}</p>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>