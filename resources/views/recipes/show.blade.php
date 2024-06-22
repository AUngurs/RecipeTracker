<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $recipe->Name }}</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
</head>

<body style="background-color: #fff">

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

        <div class="content">
            <a href="{{ url()->previous() }}" class="back-button">
            <img src="{{ asset('images/back-arrow.png') }}" alt="Back">
            </a>
            <div class="recipe-details">
                <h2>{{ $recipe->Name }}</h2>
                <p><span class="label">Author:</span> {{ $users->where('id', $recipe->UserID)->first()->name }}</p>
                <p><span class="label">Country:</span> {{ $recipe->Country }}</p>
                <p><span class="label">Time:</span> {{ $recipe->Time }} minutes</p>
                <p><span class="label">Difficulty:</span> {{ $recipe->Difficulty }}/5</p>
                <p><span class="label">Instructions:</span> {{ $recipe->Instructions }}</p>
                <img src="{{ asset('images/' . $recipe->Picture) }}" alt="Recipe Picture">
            </div>
        </div>
    </div>

</body>
</html>