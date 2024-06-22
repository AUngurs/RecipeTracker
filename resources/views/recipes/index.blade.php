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
        <div class="sidebar">
            @auth
            <img src="{{ asset('images/profile.png') }}" alt="Profile Picture">
            <button>Ingredient Basket</button>
            <button>My Recipes</button>
            <button>Favourites</button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">Log Out</button>
            </form>
            @else
            <a href="{{ route('login') }}">
                <button>Log In</button>
            </a>
            @endauth
        </div>

        <div class="recipes">
            <div class="sorting-options">
                <div>
                    <label for="difficulty">Difficulty:</label>
                    <select name="difficulty" id="difficulty">
                        <option value="">Any</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </div>
                <div>
                    <label for="time">Time:</label>
                    <select name="time" id="time">
                        <option value="<15">Less than 15 minutes</option>
                        <option value="15-30">15 to 30 minutes</option>
                        <option value="30-45">30 to 45 minutes</option>
                        <option value="45-60">45 to 60 minutes</option>
                        <option value=">60">More than 60 minutes</option>
                    </select>
                </div>
                <div>
                    <label for="country">Country:</label>
                    <select name="country" id="country">
                        <option value="">Any</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country }}">{{ $country }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            

            @foreach ($recipes as $recipe)
                <div class="recipe">
                    <h2><a href="{{ route('recipes.show', $recipe->id) }}">{{ $recipe->Name }}</a></h2>
                    <p>A recipe by {{ $users->where('id', $recipe->UserID)->first()->name }}</p>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>